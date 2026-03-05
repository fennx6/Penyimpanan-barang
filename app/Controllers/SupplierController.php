<?php

require_once __DIR__ . '/../Models/Supplier.php';

class SupplierController
{
    /** @var mysqli */
    private $db;

    /** @var Supplier */
    private $supplierModel;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
        $this->supplierModel = new Supplier($db);
    }

    /**
     * Ambil data untuk halaman supplier (statistik + list supplier dengan pencarian).
     *
     * @return array{total_supplier:int,total_barang:int,supplier_list:array}
     */
    public function index(?string $q = null): array
    {
        $supplierList = $this->supplierModel->all($q);

        $rowSupplier = mysqli_fetch_assoc(mysqli_query($this->db, 'SELECT COUNT(*) AS total FROM supplier'));
        $totalSupplier = $rowSupplier ? (int) $rowSupplier['total'] : 0;

        $rowBarang = mysqli_fetch_assoc(mysqli_query($this->db, 'SELECT COUNT(*) AS total FROM perangkat_it'));
        $totalBarang = $rowBarang ? (int) $rowBarang['total'] : 0;

        return [
            'total_supplier' => $totalSupplier,
            'total_barang'   => $totalBarang,
            'supplier_list'  => $supplierList,
        ];
    }

    /**
     * Proses simpan supplier baru.
     * Mengembalikan kode status untuk dipakai di view (mis. simpan_sukses, validasi_kontak, simpan_gagal).
     */
    public function store(array $input, string $currentUser): string
    {
        $nama   = $input['nama_supplier'] ?? '';
        $kontak = $input['kontak'] ?? '';
        $alamat = $input['alamat'] ?? '';

        if ($nama === '' || $kontak === '' || $alamat === '') {
            return 'simpan_gagal';
        }

        if (!preg_match('/^[0-9+\-\s]+$/', $kontak)) {
            return 'validasi_kontak';
        }

        if ($this->supplierModel->create($nama, $kontak, $alamat, $currentUser)) {
            return 'simpan_sukses';
        }

        return 'simpan_gagal';
    }

    /**
     * Proses update supplier.
     * Mengembalikan kode status (update_sukses, update_gagal, validasi_kontak).
     */
    public function update(array $input): string
    {
        $id     = $input['id_supplier'] ?? '';
        $nama   = $input['nama_supplier'] ?? '';
        $kontak = $input['kontak'] ?? '';
        $alamat = $input['alamat'] ?? '';

        if (!preg_match('/^[0-9+\-\s]+$/', $kontak)) {
            return 'validasi_kontak';
        }

        if (!ctype_digit((string) $id)) {
            return 'update_gagal';
        }

        $idInt = (int) $id;

        if ($this->supplierModel->update($idInt, $nama, $kontak, $alamat)) {
            return 'update_sukses';
        }

        return 'update_gagal';
    }

    /**
     * Proses hapus supplier.
     * Mengembalikan kode status (hapus_sukses, hapus_gagal).
     */
    public function destroy($id): string
    {
        if (!ctype_digit((string) $id)) {
            return 'hapus_gagal';
        }

        $idInt = (int) $id;

        if ($this->supplierModel->delete($idInt)) {
            return 'hapus_sukses';
        }

        return 'hapus_gagal';
    }
}
