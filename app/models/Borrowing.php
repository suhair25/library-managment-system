<?php
/**
 * Borrowing Model - Issue, return, reserve with business rules
 */

require_once dirname(__DIR__) . '/core/Model.php';

class Borrowing extends Model
{
    private array $config;

    public function __construct()
    {
        parent::__construct();
        $this->config = require dirname(__DIR__) . '/config/app.php';
    }

    /**
     * Mark overdue borrowings
     */
    public function updateOverdueStatus(): void
    {
        $stmt = $this->db->prepare(
            "UPDATE borrowings SET status = 'overdue'
             WHERE status = 'borrowed' AND due_date < CURDATE() AND return_date IS NULL"
        );
        $stmt->execute();
    }

    /**
     * Count active borrowings for a member
     */
    public function countActiveByMember(int $memberId): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM borrowings
             WHERE member_id = ? AND status IN ('borrowed', 'overdue')"
        );
        $stmt->execute([$memberId]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Issue a book to a member
     */
    public function issueBook(int $memberId, int $bookId): array
    {
        $this->updateOverdueStatus();

        $maxBorrowings = (int) ($this->config['MAX_BORROWINGS'] ?? 3);
        $loanDays = (int) ($this->config['LOAN_DAYS'] ?? 14);

        // Check member
        $stmt = $this->db->prepare('SELECT * FROM members WHERE id = ?');
        $stmt->execute([$memberId]);
        $member = $stmt->fetch();

        if (!$member) {
            return ['success' => false, 'message' => 'Member not found.'];
        }
        if ($member['status'] !== 'active') {
            return ['success' => false, 'message' => 'Member is not active. Cannot issue books.'];
        }
        if ($member['membership_expiry'] < date('Y-m-d')) {
            return ['success' => false, 'message' => 'Membership has expired. Please renew first.'];
        }

        // Check active borrowings limit
        if ($this->countActiveByMember($memberId) >= $maxBorrowings) {
            return ['success' => false, 'message' => "Member already has {$maxBorrowings} active borrowings."];
        }

        // Check unpaid fines
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM fines WHERE member_id = ? AND status = 'unpaid'"
        );
        $stmt->execute([$memberId]);
        if ((int) $stmt->fetchColumn() > 0) {
            return ['success' => false, 'message' => 'Member has unpaid fines. Payment required before borrowing.'];
        }

        // Check book availability
        $stmt = $this->db->prepare('SELECT * FROM books WHERE id = ?');
        $stmt->execute([$bookId]);
        $book = $stmt->fetch();

        if (!$book) {
            return ['success' => false, 'message' => 'Book not found.'];
        }
        if ((int) $book['available_copies'] <= 0) {
            return ['success' => false, 'message' => 'No copies available. Member can reserve this book.'];
        }

        try {
            $this->db->beginTransaction();

            $issueDate = date('Y-m-d');
            $dueDate = date('Y-m-d', strtotime("+{$loanDays} days"));

            $stmt = $this->db->prepare(
                "INSERT INTO borrowings (member_id, book_id, issue_date, due_date, status)
                 VALUES (?, ?, ?, ?, 'borrowed')"
            );
            $stmt->execute([$memberId, $bookId, $issueDate, $dueDate]);

            $stmt = $this->db->prepare(
                'UPDATE books SET available_copies = available_copies - 1 WHERE id = ? AND available_copies > 0'
            );
            $stmt->execute([$bookId]);

            if ($stmt->rowCount() === 0) {
                throw new Exception('Failed to update book availability.');
            }

            $this->db->commit();
            return ['success' => true, 'message' => 'Book issued successfully. Due date: ' . $dueDate];
        } catch (Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => 'Failed to issue book. Please try again.'];
        }
    }

    /**
     * Return a borrowed book
     */
    public function returnBook(int $borrowingId): array
    {
        require_once dirname(__DIR__) . '/models/Fine.php';

        $this->updateOverdueStatus();

        $stmt = $this->db->prepare(
            "SELECT br.*, b.title FROM borrowings br
             JOIN books b ON br.book_id = b.id
             WHERE br.id = ? AND br.status IN ('borrowed', 'overdue')"
        );
        $stmt->execute([$borrowingId]);
        $borrowing = $stmt->fetch();

        if (!$borrowing) {
            return ['success' => false, 'message' => 'Active borrowing record not found.'];
        }

        try {
            $this->db->beginTransaction();

            $returnDate = date('Y-m-d');

            $stmt = $this->db->prepare(
                "UPDATE borrowings SET return_date = ?, status = 'returned' WHERE id = ?"
            );
            $stmt->execute([$returnDate, $borrowingId]);

            $stmt = $this->db->prepare(
                'UPDATE books SET available_copies = available_copies + 1 WHERE id = ?'
            );
            $stmt->execute([$borrowing['book_id']]);

            // Calculate and create fine if overdue
            if ($borrowing['due_date'] < $returnDate) {
                $fineModel = new Fine();
                $fineModel->createFromBorrowing($borrowingId, $borrowing['member_id'], $borrowing['due_date'], $returnDate);
            }

            // Check for reservations on this book
            $stmt = $this->db->prepare(
                "SELECT * FROM borrowings WHERE book_id = ? AND status = 'reserved' ORDER BY created_at ASC LIMIT 1"
            );
            $stmt->execute([$borrowing['book_id']]);
            $reservation = $stmt->fetch();

            $message = 'Book returned successfully.';
            if ($reservation) {
                $message .= ' A reservation exists for this book by member ID ' . $reservation['reserved_for_member_id'] . '.';
            }

            $this->db->commit();
            return ['success' => true, 'message' => $message];
        } catch (Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => 'Failed to return book. Please try again.'];
        }
    }

    /**
     * Reserve a book when unavailable
     */
    public function reserveBook(int $memberId, int $bookId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM books WHERE id = ?');
        $stmt->execute([$bookId]);
        $book = $stmt->fetch();

        if (!$book) {
            return ['success' => false, 'message' => 'Book not found.'];
        }
        if ((int) $book['available_copies'] > 0) {
            return ['success' => false, 'message' => 'Book is available. Please borrow instead of reserving.'];
        }

        // Check existing reservation
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM borrowings
             WHERE book_id = ? AND reserved_for_member_id = ? AND status = 'reserved'"
        );
        $stmt->execute([$bookId, $memberId]);
        if ((int) $stmt->fetchColumn() > 0) {
            return ['success' => false, 'message' => 'You already have a reservation for this book.'];
        }

        $stmt = $this->db->prepare(
            "INSERT INTO borrowings (member_id, book_id, status, reserved_for_member_id)
             VALUES (?, ?, 'reserved', ?)"
        );
        $stmt->execute([$memberId, $bookId, $memberId]);

        return ['success' => true, 'message' => 'Book reserved successfully. You will be notified when available.'];
    }

    /**
     * Get all active borrowings with member and book details
     */
    public function getActiveBorrowings(int $limit = 10, int $offset = 0): array
    {
        $this->updateOverdueStatus();

        $stmt = $this->db->prepare(
            "SELECT br.*, m.full_name, m.member_code, b.title, b.isbn
             FROM borrowings br
             JOIN members m ON br.member_id = m.id
             JOIN books b ON br.book_id = b.id
             WHERE br.status IN ('borrowed', 'overdue')
             ORDER BY br.due_date ASC
             LIMIT ? OFFSET ?"
        );
        $stmt->execute([$limit, $offset]);
        return $stmt->fetchAll();
    }

    public function countActiveBorrowings(): int
    {
        $stmt = $this->db->query(
            "SELECT COUNT(*) FROM borrowings WHERE status IN ('borrowed', 'overdue')"
        );
        return (int) $stmt->fetchColumn();
    }

    /**
     * Get borrowings issued today
     */
    public function countBorrowedToday(): int
    {
        $stmt = $this->db->query(
            "SELECT COUNT(*) FROM borrowings WHERE issue_date = CURDATE() AND status != 'reserved'"
        );
        return (int) $stmt->fetchColumn();
    }

    /**
     * Get overdue books report data
     */
    public function getOverdueBooks(): array
    {
        $this->updateOverdueStatus();

        $stmt = $this->db->query(
            "SELECT br.*, m.full_name, m.member_code, m.phone, b.title, b.isbn,
                    DATEDIFF(CURDATE(), br.due_date) AS days_overdue
             FROM borrowings br
             JOIN members m ON br.member_id = m.id
             JOIN books b ON br.book_id = b.id
             WHERE br.status IN ('borrowed', 'overdue') AND br.due_date < CURDATE()
             ORDER BY br.due_date ASC"
        );
        return $stmt->fetchAll();
    }

    /**
     * Monthly borrowing activity for charts
     */
    public function getMonthlyActivity(int $months = 12): array
    {
        $stmt = $this->db->prepare(
            "SELECT DATE_FORMAT(issue_date, '%Y-%m') AS month, COUNT(*) AS count
             FROM borrowings
             WHERE issue_date IS NOT NULL AND issue_date >= DATE_SUB(CURDATE(), INTERVAL ? MONTH)
             GROUP BY DATE_FORMAT(issue_date, '%Y-%m')
             ORDER BY month ASC"
        );
        $stmt->execute([$months]);
        return $stmt->fetchAll();
    }

    /**
     * Most borrowed books report
     */
    public function getMostBorrowed(int $limit = 10): array
    {
        $stmt = $this->db->prepare(
            "SELECT b.title, b.author, b.isbn, COUNT(br.id) AS borrow_count
             FROM borrowings br
             JOIN books b ON br.book_id = b.id
             WHERE br.status != 'reserved'
             GROUP BY br.book_id
             ORDER BY borrow_count DESC
             LIMIT ?"
        );
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    /**
     * Recent borrowings for dashboard
     */
    public function getRecent(int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            "SELECT br.*, m.full_name, b.title
             FROM borrowings br
             JOIN members m ON br.member_id = m.id
             JOIN books b ON br.book_id = b.id
             WHERE br.status != 'reserved'
             ORDER BY br.created_at DESC
             LIMIT ?"
        );
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    /**
     * Get reservations list
     */
    public function getReservations(): array
    {
        $stmt = $this->db->query(
            "SELECT br.*, m.full_name, m.member_code, b.title, b.isbn
             FROM borrowings br
             JOIN members m ON br.reserved_for_member_id = m.id
             JOIN books b ON br.book_id = b.id
             WHERE br.status = 'reserved'
             ORDER BY br.created_at ASC"
        );
        return $stmt->fetchAll();
    }
}
