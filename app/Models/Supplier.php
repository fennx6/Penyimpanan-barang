<?php

class Supplier
{
    /** @var mysqli */
    private $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    /**
     * Ambil semua supplier dengan optional pencarian nama.
     */
    public function all(?string $q = null): array
    {
        $where = ' WHERE 1=1';

        if ($q !== null && $q !== '') {
            $search = mysqli_real_escape_string($this->db, $q);
            $where .= " AND nama_supplier LIKE '%$search%'";
        }

        $rows = [];
        $sql = 'SELECT * FROM supplier' . $where . ' ORDER BY id_supplier DESC';
        $result = mysqli_query($this->db, $sql);

        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
        }

        return $rows;
    }

    public function create(string $nama, string $kontak, string $alamat, string $createdBy): bool
    {
        $stmt = mysqli_prepare($this->db, 'INSERT INTO supplier (nama_supplier, kontak, alamat, created_by) VALUES (?, ?, ?, ?)');
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'ssss', $nama, $kontak, $alamat, $createdBy);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $ok;
    }

    public function update(int $id, string $nama, string $kontak, string $alamat): bool
    {
        $stmt = mysqli_prepare($this->db, 'UPDATE supplier SET nama_supplier = ?, kontak = ?, alamat = ? WHERE id_supplier = ?');
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'sssi', $nama, $kontak, $alamat, $id);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $ok;
    }

    public function delete(int $id): bool
    {
        $stmt = mysqli_prepare($this->db, 'DELETE FROM supplier WHERE id_supplier = ?');
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'i', $id);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $ok;
    }
}
