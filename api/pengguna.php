<?php
session_start();
header('Content-Type: application/json');

function json_response($data, int $statusCode = 200): void {
    http_response_code($statusCode);
    echo json_encode($data);
    exit;
}

// Wajib login pakai session,
// KECUALI jika request membawa api_token khusus untuk testing.
// NOTE: Jangan pakai api_token ini di production.
if (
    !isset($_SESSION['username']) &&
    (!isset($_GET['api_token']) || $_GET['api_token'] !== 'TEST123')
) {
    json_response([
        'success' => false,
        'message' => 'Unauthorized: please login first.',
    ], 401);
}

include '../config/koneksi.php';

$method = $_SERVER['REQUEST_METHOD'];

function read_json_body(): array {
    $raw = file_get_contents('php://input');
    if ($raw === false || $raw === '') {
        return [];
    }
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

// Hanya Admin yang boleh ubah data user (POST/PUT/DELETE)
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'Admin';

switch ($method) {
    case 'GET':
        // GET /api/pengguna.php atau /api/pengguna.php?id=1
        if (isset($_GET['id']) && ctype_digit((string)$_GET['id'])) {
            $id = (int) $_GET['id'];
            $stmt = mysqli_prepare($koneksi, 'SELECT id, username, role FROM users WHERE id = ?');
            if (!$stmt) {
                json_response(['success' => false, 'message' => 'DB error'], 500);
            }
            mysqli_stmt_bind_param($stmt, 'i', $id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $row = mysqli_fetch_assoc($result);
            mysqli_stmt_close($stmt);

            if (!$row) {
                json_response(['success' => false, 'message' => 'Not found'], 404);
            }

            json_response(['success' => true, 'data' => $row]);
        } else {
            $rows = [];
            $result = mysqli_query($koneksi, 'SELECT id, username, role FROM users ORDER BY id DESC');
            if ($result) {
                while ($r = mysqli_fetch_assoc($result)) {
                    $rows[] = $r;
                }
            }
            json_response(['success' => true, 'data' => $rows]);
        }
        break;

    case 'POST':
        if (!$isAdmin) {
            json_response(['success' => false, 'message' => 'Forbidden: admin only'], 403);
        }
        $body = read_json_body();
        $username = $body['username'] ?? ($_POST['username'] ?? null);
        $password = $body['password'] ?? ($_POST['password'] ?? null);
        $role     = $body['role'] ?? ($_POST['role'] ?? 'User');

        if ($username === null || $password === null) {
            json_response(['success' => false, 'message' => 'username dan password wajib diisi'], 400);
        }

        // Cek username duplikat
        $stmt = mysqli_prepare($koneksi, 'SELECT id FROM users WHERE username = ?');
        if (!$stmt) {
            json_response(['success' => false, 'message' => 'DB error'], 500);
        }
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($res && mysqli_fetch_assoc($res)) {
            mysqli_stmt_close($stmt);
            json_response(['success' => false, 'message' => 'Username sudah terdaftar'], 400);
        }
        mysqli_stmt_close($stmt);

        // Simpan password PLAIN sesuai aplikasi
        $stmt = mysqli_prepare($koneksi, 'INSERT INTO users (username, password, role) VALUES (?, ?, ?)');
        if (!$stmt) {
            json_response(['success' => false, 'message' => 'DB error'], 500);
        }
        mysqli_stmt_bind_param($stmt, 'sss', $username, $password, $role);
        $ok = mysqli_stmt_execute($stmt);
        $newId = $ok ? mysqli_insert_id($koneksi) : null;
        mysqli_stmt_close($stmt);

        if (!$ok) {
            json_response(['success' => false, 'message' => 'Gagal menyimpan user'], 500);
        }

        json_response([
            'success' => true,
            'message' => 'User berhasil dibuat',
            'id' => $newId,
        ], 201);

    case 'PUT':
        if (!$isAdmin) {
            json_response(['success' => false, 'message' => 'Forbidden: admin only'], 403);
        }
        if (!isset($_GET['id']) || !ctype_digit((string)$_GET['id'])) {
            json_response(['success' => false, 'message' => 'ID tidak valid'], 400);
        }
        $id = (int) $_GET['id'];
        $body = read_json_body();

        $username = $body['username'] ?? null;
        $password = $body['password'] ?? null; // boleh kosong artinya tidak diubah
        $role     = $body['role'] ?? null;

        if ($username === null || $role === null) {
            json_response(['success' => false, 'message' => 'username dan role wajib diisi'], 400);
        }

        if ($password !== null && $password !== '') {
            $stmt = mysqli_prepare($koneksi, 'UPDATE users SET username = ?, password = ?, role = ? WHERE id = ?');
            if (!$stmt) {
                json_response(['success' => false, 'message' => 'DB error'], 500);
            }
            mysqli_stmt_bind_param($stmt, 'sssi', $username, $password, $role, $id);
        } else {
            $stmt = mysqli_prepare($koneksi, 'UPDATE users SET username = ?, role = ? WHERE id = ?');
            if (!$stmt) {
                json_response(['success' => false, 'message' => 'DB error'], 500);
            }
            mysqli_stmt_bind_param($stmt, 'ssi', $username, $role, $id);
        }

        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if (!$ok) {
            json_response(['success' => false, 'message' => 'Gagal mengupdate user'], 500);
        }

        json_response(['success' => true, 'message' => 'User berhasil diperbarui']);

    case 'DELETE':
        if (!$isAdmin) {
            json_response(['success' => false, 'message' => 'Forbidden: admin only'], 403);
        }
        if (!isset($_GET['id']) || !ctype_digit((string)$_GET['id'])) {
            json_response(['success' => false, 'message' => 'ID tidak valid'], 400);
        }
        $id = (int) $_GET['id'];

        // Cegah hapus diri sendiri
        if (isset($_SESSION['user_id']) && $id === (int) $_SESSION['user_id']) {
            json_response(['success' => false, 'message' => 'Tidak boleh menghapus akun sendiri'], 400);
        }

        $stmt = mysqli_prepare($koneksi, 'DELETE FROM users WHERE id = ?');
        if (!$stmt) {
            json_response(['success' => false, 'message' => 'DB error'], 500);
        }
        mysqli_stmt_bind_param($stmt, 'i', $id);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if (!$ok) {
            json_response(['success' => false, 'message' => 'Gagal menghapus user'], 500);
        }

        json_response(['success' => true, 'message' => 'User berhasil dihapus']);

    default:
        json_response([
            'success' => false,
            'message' => 'Method tidak diizinkan',
        ], 405);
}
