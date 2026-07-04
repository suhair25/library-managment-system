<?php
/**
 * Member Model - Registration, renewal, suspend
 */

require_once dirname(__DIR__) . '/core/Model.php';

class Member extends Model
{
    /**
     * Generate next member code: MEM-YYYY-0001
     */
    public function generateMemberCode(): string
    {
        $year = date('Y');
        $prefix = "MEM-{$year}-";

        $stmt = $this->db->prepare(
            'SELECT member_code FROM members WHERE member_code LIKE ? ORDER BY id DESC LIMIT 1'
        );
        $stmt->execute([$prefix . '%']);
        $last = $stmt->fetchColumn();

        if ($last) {
            $num = (int) substr($last, -4) + 1;
        } else {
            $num = 1;
        }

        return $prefix . str_pad((string) $num, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Get paginated members with search
     */
    public function getAll(string $search = '', string $status = '', int $limit = 10, int $offset = 0): array
    {
        $sql = 'SELECT m.*, u.username FROM members m
                LEFT JOIN users u ON u.member_id = m.id
                WHERE 1=1';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (m.full_name LIKE ? OR m.member_code LIKE ? OR m.email LIKE ?)';
            $term = '%' . $search . '%';
            $params = array_merge($params, [$term, $term, $term]);
        }

        if ($status !== '') {
            $sql .= ' AND m.status = ?';
            $params[] = $status;
        }

        $sql .= ' ORDER BY m.created_at DESC LIMIT ? OFFSET ?';
        $params[] = $limit;
        $params[] = $offset;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countAll(string $search = '', string $status = ''): int
    {
        $sql = 'SELECT COUNT(*) FROM members WHERE 1=1';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (full_name LIKE ? OR member_code LIKE ? OR email LIKE ?)';
            $term = '%' . $search . '%';
            $params = array_merge($params, [$term, $term, $term]);
        }

        if ($status !== '') {
            $sql .= ' AND status = ?';
            $params[] = $status;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM members WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $member = $stmt->fetch();
        return $member ?: null;
    }

    public function create(array $data): int
    {
        $memberCode = $this->generateMemberCode();

        $stmt = $this->db->prepare(
            'INSERT INTO members (member_code, full_name, email, phone, address, membership_start, membership_expiry, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $memberCode,
            $data['full_name'],
            $data['email'],
            $data['phone'] ?? null,
            $data['address'] ?? null,
            $data['membership_start'],
            $data['membership_expiry'],
            $data['status'] ?? 'active',
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE members SET full_name = ?, email = ?, phone = ?, address = ?,
             membership_start = ?, membership_expiry = ?, status = ? WHERE id = ?'
        );
        return $stmt->execute([
            $data['full_name'],
            $data['email'],
            $data['phone'] ?? null,
            $data['address'] ?? null,
            $data['membership_start'],
            $data['membership_expiry'],
            $data['status'],
            $id,
        ]);
    }

    /**
     * Renew membership by 1 year from today or current expiry (whichever is later)
     */
    public function renew(int $id): bool
    {
        $member = $this->findById($id);
        if (!$member) {
            return false;
        }

        $baseDate = max(date('Y-m-d'), $member['membership_expiry']);
        $newExpiry = date('Y-m-d', strtotime($baseDate . ' +1 year'));

        $stmt = $this->db->prepare(
            'UPDATE members SET membership_expiry = ?, status = ? WHERE id = ?'
        );
        return $stmt->execute([$newExpiry, 'active', $id]);
    }

    /**
     * Suspend member
     */
    public function suspend(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE members SET status = ? WHERE id = ?');
        return $stmt->execute(['suspended', $id]);
    }

    /**
     * Activate member
     */
    public function activate(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE members SET status = ? WHERE id = ?');
        return $stmt->execute(['active', $id]);
    }

    /**
     * Get borrowing history for a member
     */
    public function getBorrowingHistory(int $memberId): array
    {
        $stmt = $this->db->prepare(
            'SELECT br.*, b.title, b.isbn, b.author
             FROM borrowings br
             JOIN books b ON br.book_id = b.id
             WHERE br.member_id = ? AND br.status != ?
             ORDER BY br.created_at DESC'
        );
        $stmt->execute([$memberId, 'reserved']);
        return $stmt->fetchAll();
    }

    /**
     * Count active members for dashboard
     */
    public function countActive(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM members WHERE status = 'active'");
        return (int) $stmt->fetchColumn();
    }

    /**
     * Get all active members for dropdown
     */
    public function getActiveMembers(): array
    {
        $stmt = $this->db->query(
            "SELECT id, member_code, full_name FROM members WHERE status = 'active' ORDER BY full_name ASC"
        );
        return $stmt->fetchAll();
    }
}
