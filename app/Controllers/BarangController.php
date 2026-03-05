<?php

require_once __DIR__ . '/../Models/Barang.php';

class BarangController
{
    /** @var mysqli */
    private $db;

    /** @var Barang */
    private $barangModel;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
        $this->barangModel = new Barang($db);
    }

    /**
     * Ambil data untuk halaman index (statistik + list barang dengan filter).
     *
     * @return array{total_barang:int,total_user:int,barang_list:array}
     */
    public function index(?string $q = null, ?string $statusFilter = null): array
    {
        $barangList = $this->barangModel->all($q, $statusFilter);

        // Statistik total barang
        $rowBarang = mysqli_fetch_assoc(mysqli_query($this->db, 'SELECT COUNT(*) AS total FROM perangkat_it'));
        $totalBarang = $rowBarang ? (int) $rowBarang['total'] : 0;

        // Statistik total user
        $rowUser = mysqli_fetch_assoc(mysqli_query($this->db, 'SELECT COUNT(*) AS total FROM users'));
        $totalUser = $rowUser ? (int) $rowUser['total'] : 0;

        return [
            'total_barang' => $totalBarang,
            'total_user'   => $totalUser,
            'barang_list'  => $barangList,
        ];
    }

    /**
     * Proses simpan barang baru dari input form.
     */
    public function store(array $input): bool
    {
        $nama   = $input['nama_perangkat'] ?? '';
        $status = $input['status'] ?? '';
        $deskripsi = $input['deskripsi'] ?? '';

        if ($nama === '' || $status === '') {
            return false;
        }

        return $this->barangModel->create($nama, $status, $deskripsi);
    }

    /**
     * Proses update barang dari input form.
     */
    public function update(array $input): bool
    {
        $id       = $input['id'] ?? '';
        $nama     = $input['nama_perangkat'] ?? '';
        $status   = $input['status'] ?? '';
        $deskripsi = $input['deskripsi'] ?? '';

        if (!ctype_digit((string) $id)) {
            return false;
        }

        $idInt = (int) $id;
        if ($nama === '' || $status === '') {
            return false;
        }

        return $this->barangModel->update($idInt, $nama, $status, $deskripsi);
    }

    /**
     * Proses hapus barang berdasarkan id.
     */
    public function destroy($id): bool
    {
        if (!ctype_digit((string) $id)) {
            return false;
        }

        $idInt = (int) $id;
        return $this->barangModel->delete($idInt);
    }
}
