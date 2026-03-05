<?php

class Barang
{
    /** @var mysqli */
    private $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    /**
     * Ambil semua data perangkat dengan optional pencarian dan filter status.
     */
    public function all(?string $q = null, ?string $statusFilter = null): array
    {
        $where = " WHERE 1=1";

        if ($q !== null && $q !== '') {
            $search = mysqli_real_escape_string($this->db, $q);
            $where .= " AND nama_perangkat LIKE '%$search%'";
        }

        if ($statusFilter !== null && $statusFilter !== '') {
            $status = mysqli_real_escape_string($this->db, $statusFilter);
            $where .= " AND status = '$status'";
        }

        $rows = [];
        $sql = "SELECT * FROM perangkat_it" . $where . " ORDER BY id DESC";
        $result = mysqli_query($this->db, $sql);

        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
        }

        return $rows;
    }

    /**
     * Simpan data perangkat baru.
     */
    public function create(string $nama, string $status, string $deskripsi = ''): bool
    {
        $stmt = mysqli_prepare($this->db, 'INSERT INTO perangkat_it (nama_perangkat, status, deskripsi) VALUES (?, ?, ?)');
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'sss', $nama, $status, $deskripsi);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $ok;
    }

    /**
     * Update data perangkat.
     */
    public function update(int $id, string $nama, string $status, string $deskripsi = ''): bool
    {
        $stmt = mysqli_prepare($this->db, 'UPDATE perangkat_it SET nama_perangkat = ?, status = ?, deskripsi = ? WHERE id = ?');
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'sssi', $nama, $status, $deskripsi, $id);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $ok;
    }

    /**
     * Hapus data perangkat.
     */
    public function delete(int $id): bool
    {
        $stmt = mysqli_prepare($this->db, 'DELETE FROM perangkat_it WHERE id = ?');
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'i', $id);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $ok;
    }
}
