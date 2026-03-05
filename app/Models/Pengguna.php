<?php

class Pengguna
{
    /** @var mysqli */
    private $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    /**
     * Ambil semua user.
     */
    public function all(): array
    {
        $rows = [];
        $result = mysqli_query($this->db, 'SELECT * FROM users');
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    public function create(string $username, string $password, string $role): bool
    {
        $stmt = mysqli_prepare($this->db, 'INSERT INTO users (username, password, role) VALUES (?, ?, ?)');
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'sss', $username, $password, $role);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $ok;
    }

    public function updateWithPassword(int $id, string $username, string $password, string $role): bool
    {
        $stmt = mysqli_prepare($this->db, 'UPDATE users SET username = ?, password = ?, role = ? WHERE id = ?');
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'sssi', $username, $password, $role, $id);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $ok;
    }

    public function updateWithoutPassword(int $id, string $username, string $role): bool
    {
        $stmt = mysqli_prepare($this->db, 'UPDATE users SET username = ?, role = ? WHERE id = ?');
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'ssi', $username, $role, $id);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $ok;
    }

    public function delete(int $id): bool
    {
        $stmt = mysqli_prepare($this->db, 'DELETE FROM users WHERE id = ?');
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'i', $id);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $ok;
    }
}
