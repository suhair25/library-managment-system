<?php
/**
 * Book Model - Catalogue CRUD and search
 */

require_once dirname(__DIR__) . '/core/Model.php';

class Book extends Model
{
    /**
     * Get paginated books with optional search and genre filter
     */
    public function getAll(string $search = '', string $genre = '', int $limit = 10, int $offset = 0): array
    {
        $sql = 'SELECT * FROM books WHERE 1=1';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (title LIKE ? OR author LIKE ? OR isbn LIKE ?)';
            $term = '%' . $search . '%';
            $params = array_merge($params, [$term, $term, $term]);
        }

        if ($genre !== '') {
            $sql .= ' AND genre = ?';
            $params[] = $genre;
        }

        $sql .= ' ORDER BY title ASC LIMIT ? OFFSET ?';
        $params[] = $limit;
        $params[] = $offset;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Count books for pagination
     */
    public function countAll(string $search = '', string $genre = ''): int
    {
        $sql = 'SELECT COUNT(*) FROM books WHERE 1=1';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (title LIKE ? OR author LIKE ? OR isbn LIKE ?)';
            $term = '%' . $search . '%';
            $params = array_merge($params, [$term, $term, $term]);
        }

        if ($genre !== '') {
            $sql .= ' AND genre = ?';
            $params[] = $genre;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Get distinct genres for filter dropdown
     */
    public function getGenres(): array
    {
        $stmt = $this->db->query('SELECT DISTINCT genre FROM books ORDER BY genre ASC');
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * Find book by ID
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM books WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $book = $stmt->fetch();
        return $book ?: null;
    }

    /**
     * Find book by ISBN
     */
    public function findByIsbn(string $isbn, ?int $excludeId = null): ?array
    {
        $sql = 'SELECT * FROM books WHERE isbn = ?';
        $params = [$isbn];

        if ($excludeId !== null) {
            $sql .= ' AND id != ?';
            $params[] = $excludeId;
        }

        $stmt = $this->db->prepare($sql . ' LIMIT 1');
        $stmt->execute($params);
        $book = $stmt->fetch();
        return $book ?: null;
    }

    /**
     * Create new book
     */
    public function create(array $data): int
    {
        $totalCopies = (int) $data['total_copies'];

        $stmt = $this->db->prepare(
            'INSERT INTO books (isbn, title, author, genre, publisher, publication_year, total_copies, available_copies, description)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['isbn'],
            $data['title'],
            $data['author'],
            $data['genre'],
            $data['publisher'] ?? null,
            $data['publication_year'] ?: null,
            $totalCopies,
            $totalCopies,
            $data['description'] ?? null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Update existing book
     */
    public function update(int $id, array $data): bool
    {
        $book = $this->findById($id);
        if (!$book) {
            return false;
        }

        $totalCopies = (int) $data['total_copies'];
        $borrowed = (int) $book['total_copies'] - (int) $book['available_copies'];
        $availableCopies = max(0, $totalCopies - $borrowed);

        $stmt = $this->db->prepare(
            'UPDATE books SET isbn = ?, title = ?, author = ?, genre = ?, publisher = ?,
             publication_year = ?, total_copies = ?, available_copies = ?, description = ?
             WHERE id = ?'
        );
        return $stmt->execute([
            $data['isbn'],
            $data['title'],
            $data['author'],
            $data['genre'],
            $data['publisher'] ?? null,
            $data['publication_year'] ?: null,
            $totalCopies,
            $availableCopies,
            $data['description'] ?? null,
            $id,
        ]);
    }

    /**
     * Delete book if no active borrowings
     */
    public function delete(int $id): array
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM borrowings WHERE book_id = ? AND status IN ('borrowed', 'overdue', 'reserved')"
        );
        $stmt->execute([$id]);
        if ((int) $stmt->fetchColumn() > 0) {
            return ['success' => false, 'message' => 'Cannot delete book with active borrowings or reservations.'];
        }

        $stmt = $this->db->prepare('DELETE FROM books WHERE id = ?');
        $stmt->execute([$id]);
        return ['success' => true, 'message' => 'Book deleted successfully.'];
    }

    /**
     * Get books available for borrowing
     */
    public function getAvailable(): array
    {
        $stmt = $this->db->query(
            'SELECT * FROM books WHERE available_copies > 0 ORDER BY title ASC'
        );
        return $stmt->fetchAll();
    }

    /**
     * Update available copies count
     */
    public function updateAvailableCopies(int $id, int $change): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE books SET available_copies = available_copies + ? WHERE id = ? AND available_copies + ? >= 0'
        );
        return $stmt->execute([$change, $id, $change]);
    }

    /**
     * Get total book count (sum of copies) for dashboard
     */
    public function getTotalCopies(): int
    {
        $stmt = $this->db->query('SELECT COALESCE(SUM(total_copies), 0) FROM books');
        return (int) $stmt->fetchColumn();
    }

    /**
     * Get inventory status summary
     */
    public function getInventoryStatus(): array
    {
        $stmt = $this->db->query(
            'SELECT
                COALESCE(SUM(available_copies), 0) AS available,
                COALESCE(SUM(total_copies - available_copies), 0) AS borrowed
             FROM books'
        );
        return $stmt->fetch();
    }
}
