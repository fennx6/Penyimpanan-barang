<?php

require_once __DIR__ . '/../Models/Pengguna.php';

class PenggunaController
{
    /** @var mysqli */
    private $db;

    /** @var Pengguna */
    private $penggunaModel;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
        $this->penggunaModel = new Pengguna($db);
    }

    /**
     * Ambil data untuk halaman pengguna (statistik + list user).
     *
     * @return array{total_user:int,users:array}
     */
    public function index(): array
    {
        $users = $this->penggunaModel->all();
        $rowUser = mysqli_fetch_assoc(mysqli_query($this->db, 'SELECT COUNT(*) AS total FROM users'));
        $totalUser = $rowUser ? (int) $rowUser['total'] : 0;

        return [
            'total_user' => $totalUser,
            'users'      => $users,
        ];
    }

    /**
     * Simpan pengguna baru.
     * Mengembalikan kode status (simpan_sukses, simpan_gagal).
     */
    public function store(array $input): string
    {
        $username = $input['username'] ?? '';
        $password = $input['password'] ?? '';
        $role     = $input['role'] ?? '';

        if ($username === '' || $password === '' || $role === '') {
            return 'simpan_gagal';
        }

        if ($this->penggunaModel->create($username, $password, $role)) {
            return 'simpan_sukses';
        }

        return 'simpan_gagal';
    }

    /**
     * Update data pengguna.
     * Mengembalikan kode status (update_sukses, update_gagal).
     */
    public function update(array $input): string
    {
        $id   = $input['id'] ?? '';
        $user = $input['username'] ?? '';
        $role = $input['role'] ?? '';

        if (!ctype_digit((string) $id)) {
            return 'update_gagal';
        }

        $idInt = (int) $id;

        if (!empty($input['password'])) {
            $password = $input['password'];
            $ok = $this->penggunaModel->updateWithPassword($idInt, $user, $password, $role);
        } else {
            $ok = $this->penggunaModel->updateWithoutPassword($idInt, $user, $role);
        }

        return $ok ? 'update_sukses' : 'update_gagal';
    }

    /**
     * Hapus pengguna.
     * Mengembalikan kode status (hapus_sukses, hapus_gagal, gagal_hapus_diri).
     */
    public function destroy($id, ?int $currentUserId = null): string
    {
        if (!ctype_digit((string) $id)) {
            return 'hapus_gagal';
        }

        $idInt = (int) $id;

        if ($currentUserId !== null && $idInt === $currentUserId) {
            return 'gagal_hapus_diri';
        }

        if ($this->penggunaModel->delete($idInt)) {
            return 'hapus_sukses';
        }

        return 'hapus_gagal';
    }
}
