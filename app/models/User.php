<?php
/**
 * User Model - Authentication queries
 */

require_once dirname(__DIR__) . '/core/Model.php';

class User extends Model
{
    /**
     * Find user by username or email for login
     */
    public function findByUsernameOrEmail(string $identifier): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM users WHERE (username = ? OR email = ?) AND is_active = 1 LIMIT 1'
        );
        $stmt->execute([$identifier, $identifier]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    /**
     * Find user by ID
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    /**
     * Find user by member id
     */
    public function findByMemberId(int $memberId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE member_id = ? LIMIT 1');
        $stmt->execute([$memberId]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    /**
     * Verify password against stored hash
     */
    public function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    /**
     * Hash password with bcrypt
     */
    public function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT);
    }

    /**
     * Create user account linked to member
     */
    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (username, email, password, role, member_id, is_active)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['username'],
            $data['email'],
            $this->hashPassword($data['password']),
            $data['role'] ?? 'member',
            $data['member_id'] ?? null,
            $data['is_active'] ?? 1,
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Update username for an existing user
     */
    public function updateUsername(int $userId, string $username): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET username = ? WHERE id = ?');
        return $stmt->execute([$username, $userId]);
    }

    /**
     * Update email for an existing user
     */
    public function updateEmail(int $userId, string $email): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET email = ? WHERE id = ?');
        return $stmt->execute([$email, $userId]);
    }

    /**
     * Update password for an existing user
     */
    public function updatePassword(int $userId, string $password): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET password = ? WHERE id = ?');
        return $stmt->execute([$this->hashPassword($password), $userId]);
    }
}
