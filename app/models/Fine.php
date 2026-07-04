<?php
/**
 * Fine Model - Auto calculation and payment
 */

require_once dirname(__DIR__) . '/core/Model.php';

class Fine extends Model
{
    private array $config;

    public function __construct()
    {
        parent::__construct();
        $this->config = require dirname(__DIR__) . '/config/app.php';
    }

    /**
     * Create fine from overdue borrowing on return
     */
    public function createFromBorrowing(int $borrowingId, int $memberId, string $dueDate, string $returnDate): bool
    {
        $daysOverdue = (int) ((strtotime($returnDate) - strtotime($dueDate)) / 86400);
        if ($daysOverdue <= 0) {
            return false;
        }

        $fineRate = (float) ($this->config['FINE_RATE'] ?? 5);
        $amount = $daysOverdue * $fineRate;

        // Avoid duplicate fines
        $stmt = $this->db->prepare('SELECT id FROM fines WHERE borrowing_id = ?');
        $stmt->execute([$borrowingId]);
        if ($stmt->fetch()) {
            return false;
        }

        $stmt = $this->db->prepare(
            'INSERT INTO fines (borrowing_id, member_id, days_overdue, amount, status)
             VALUES (?, ?, ?, ?, ?)'
        );
        return $stmt->execute([$borrowingId, $memberId, $daysOverdue, $amount, 'unpaid']);
    }

    /**
     * Get paginated fines with filters
     */
    public function getAll(string $search = '', string $status = '', ?int $memberId = null, int $limit = 10, int $offset = 0): array
    {
        $sql = 'SELECT f.*, m.full_name, m.member_code, b.title AS book_title
                FROM fines f
                JOIN members m ON f.member_id = m.id
                JOIN borrowings br ON f.borrowing_id = br.id
                JOIN books b ON br.book_id = b.id
                WHERE 1=1';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (m.full_name LIKE ? OR m.member_code LIKE ?)';
            $term = '%' . $search . '%';
            $params = array_merge($params, [$term, $term]);
        }

        if ($status !== '') {
            $sql .= ' AND f.status = ?';
            $params[] = $status;
        }

        if ($memberId !== null) {
            $sql .= ' AND f.member_id = ?';
            $params[] = $memberId;
        }

        $sql .= ' ORDER BY f.created_at DESC LIMIT ? OFFSET ?';
        $params[] = $limit;
        $params[] = $offset;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countAll(string $search = '', string $status = '', ?int $memberId = null): int
    {
        $sql = 'SELECT COUNT(*) FROM fines f JOIN members m ON f.member_id = m.id WHERE 1=1';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (m.full_name LIKE ? OR m.member_code LIKE ?)';
            $term = '%' . $search . '%';
            $params = array_merge($params, [$term, $term]);
        }

        if ($status !== '') {
            $sql .= ' AND f.status = ?';
            $params[] = $status;
        }

        if ($memberId !== null) {
            $sql .= ' AND f.member_id = ?';
            $params[] = $memberId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT f.*, m.full_name, m.member_code, b.title AS book_title
             FROM fines f
             JOIN members m ON f.member_id = m.id
             JOIN borrowings br ON f.borrowing_id = br.id
             JOIN books b ON br.book_id = b.id
             WHERE f.id = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        $fine = $stmt->fetch();
        return $fine ?: null;
    }

    /**
     * Record fine payment
     */
    public function pay(int $id): array
    {
        $fine = $this->findById($id);
        if (!$fine) {
            return ['success' => false, 'message' => 'Fine not found.'];
        }
        if ($fine['status'] === 'paid') {
            return ['success' => false, 'message' => 'Fine is already paid.'];
        }

        $stmt = $this->db->prepare(
            "UPDATE fines SET status = 'paid', paid_at = NOW() WHERE id = ?"
        );
        $stmt->execute([$id]);

        return ['success' => true, 'message' => 'Fine payment recorded successfully. Amount: Rs.' . number_format((float) $fine['amount'], 2)];
    }

    /**
     * Check if member has unpaid fines
     */
    public function hasUnpaidFines(int $memberId): bool
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM fines WHERE member_id = ? AND status = 'unpaid'"
        );
        $stmt->execute([$memberId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Total outstanding fines for dashboard
     */
    public function getOutstandingTotal(): float
    {
        $stmt = $this->db->query(
            "SELECT COALESCE(SUM(amount), 0) FROM fines WHERE status = 'unpaid'"
        );
        return (float) $stmt->fetchColumn();
    }

    /**
     * Outstanding fines report
     */
    public function getOutstandingReport(): array
    {
        $stmt = $this->db->query(
            "SELECT f.*, m.full_name, m.member_code, m.phone, m.email, b.title AS book_title
             FROM fines f
             JOIN members m ON f.member_id = m.id
             JOIN borrowings br ON f.borrowing_id = br.id
             JOIN books b ON br.book_id = b.id
             WHERE f.status = 'unpaid'
             ORDER BY f.amount DESC"
        );
        return $stmt->fetchAll();
    }
}
