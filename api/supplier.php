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

// Hanya Admin yang boleh ubah data supplier (POST/PUT/DELETE)
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'Admin';

switch ($method) {
    case 'GET':
        // GET /api/supplier.php atau /api/supplier.php?id=1
        if (isset($_GET['id']) && ctype_digit((string)$_GET['id'])) {
            $id = (int) $_GET['id'];
            $stmt = mysqli_prepare($koneksi, 'SELECT * FROM supplier WHERE id_supplier = ?');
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
            // Pencarian nama supplier ?q=
            $where = ' WHERE 1=1';
            if (!empty($_GET['q'])) {
                $q = mysqli_real_escape_string($koneksi, $_GET['q']);
                $where .= " AND nama_supplier LIKE '%$q%'";
            }

            $rows = [];
            $result = mysqli_query($koneksi, 'SELECT * FROM supplier' . $where . ' ORDER BY id_supplier DESC');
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
        $nama   = $body['nama_supplier'] ?? ($_POST['nama_supplier'] ?? null);
        $kontak = $body['kontak'] ?? ($_POST['kontak'] ?? null);
        $alamat = $body['alamat'] ?? ($_POST['alamat'] ?? null);
        $user   = $_SESSION['username'] ?? 'system';

        if ($nama === null || $kontak === null || $alamat === null) {
            json_response(['success' => false, 'message' => 'nama_supplier, kontak, dan alamat wajib diisi'], 400);
        }

        if (!preg_match('/^[0-9+\-\s]+$/', $kontak)) {
            json_response(['success' => false, 'message' => 'Format kontak tidak valid'], 400);
        }

        $stmt = mysqli_prepare($koneksi, 'INSERT INTO supplier (nama_supplier, kontak, alamat, created_by) VALUES (?, ?, ?, ?)');
        if (!$stmt) {
            json_response(['success' => false, 'message' => 'DB error'], 500);
        }
        mysqli_stmt_bind_param($stmt, 'ssss', $nama, $kontak, $alamat, $user);
        $ok = mysqli_stmt_execute($stmt);
        $newId = $ok ? mysqli_insert_id($koneksi) : null;
        mysqli_stmt_close($stmt);

        if (!$ok) {
            json_response(['success' => false, 'message' => 'Gagal menyimpan supplier'], 500);
        }

        json_response([
            'success' => true,
            'message' => 'Supplier berhasil dibuat',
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

        $nama   = $body['nama_supplier'] ?? null;
        $kontak = $body['kontak'] ?? null;
        $alamat = $body['alamat'] ?? null;

        if ($nama === null || $kontak === null || $alamat === null) {
            json_response(['success' => false, 'message' => 'nama_supplier, kontak, dan alamat wajib diisi'], 400);
        }

        if (!preg_match('/^[0-9+\-\s]+$/', $kontak)) {
            json_response(['success' => false, 'message' => 'Format kontak tidak valid'], 400);
        }

        $stmt = mysqli_prepare($koneksi, 'UPDATE supplier SET nama_supplier = ?, kontak = ?, alamat = ? WHERE id_supplier = ?');
        if (!$stmt) {
            json_response(['success' => false, 'message' => 'DB error'], 500);
        }
        mysqli_stmt_bind_param($stmt, 'sssi', $nama, $kontak, $alamat, $id);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if (!$ok) {
            json_response(['success' => false, 'message' => 'Gagal mengupdate supplier'], 500);
        }

        json_response(['success' => true, 'message' => 'Supplier berhasil diperbarui']);

    case 'DELETE':
        if (!$isAdmin) {
            json_response(['success' => false, 'message' => 'Forbidden: admin only'], 403);
        }
        if (!isset($_GET['id']) || !ctype_digit((string)$_GET['id'])) {
            json_response(['success' => false, 'message' => 'ID tidak valid'], 400);
        }
        $id = (int) $_GET['id'];

        $stmt = mysqli_prepare($koneksi, 'DELETE FROM supplier WHERE id_supplier = ?');
        if (!$stmt) {
            json_response(['success' => false, 'message' => 'DB error'], 500);
        }
        mysqli_stmt_bind_param($stmt, 'i', $id);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if (!$ok) {
            json_response(['success' => false, 'message' => 'Gagal menghapus supplier'], 500);
        }

        json_response(['success' => true, 'message' => 'Supplier berhasil dihapus']);

    default:
        json_response([
            'success' => false,
            'message' => 'Method tidak diizinkan',
        ], 405);
}
