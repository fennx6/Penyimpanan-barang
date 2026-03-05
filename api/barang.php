<?php
session_start();
header('Content-Type: application/json');

// Simple helper for JSON responses
function json_response($data, int $statusCode = 200): void {
    http_response_code($statusCode);
    echo json_encode($data);
    exit;
}

// Wajib login pakai session yang sudah ada di website,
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

// Helper baca input JSON untuk POST/PUT
function read_json_body(): array {
    $raw = file_get_contents('php://input');
    if ($raw === false || $raw === '') {
        return [];
    }
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

switch ($method) {
    case 'GET':
        // GET /api/barang.php atau /api/barang.php?id=1
        if (isset($_GET['id']) && ctype_digit((string)$_GET['id'])) {
            $id = (int) $_GET['id'];
            $stmt = mysqli_prepare($koneksi, 'SELECT * FROM perangkat_it WHERE id = ?');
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
            // List dengan optional filter q dan status
            $where = ' WHERE 1=1';
            if (!empty($_GET['q'])) {
                $q = mysqli_real_escape_string($koneksi, $_GET['q']);
                $where .= " AND nama_perangkat LIKE '%$q%'";
            }
            if (!empty($_GET['status'])) {
                $sf = mysqli_real_escape_string($koneksi, $_GET['status']);
                $where .= " AND status = '$sf'";
            }

            $rows = [];
            $result = mysqli_query($koneksi, 'SELECT * FROM perangkat_it' . $where . ' ORDER BY id DESC');
            if ($result) {
                while ($r = mysqli_fetch_assoc($result)) {
                    $rows[] = $r;
                }
            }

            json_response(['success' => true, 'data' => $rows]);
        }
        break;

    case 'POST':
        // Bisa kirim via JSON body atau form-encoded
        $body = read_json_body();
        $nama = $body['nama_perangkat'] ?? ($_POST['nama_perangkat'] ?? null);
        $status = $body['status'] ?? ($_POST['status'] ?? null);
        $deskripsi = $body['deskripsi'] ?? ($_POST['deskripsi'] ?? '');

        if ($nama === null || $status === null) {
            json_response([
                'success' => false,
                'message' => 'nama_perangkat dan status wajib diisi',
            ], 400);
        }

        $stmt = mysqli_prepare($koneksi, 'INSERT INTO perangkat_it (nama_perangkat, status, deskripsi) VALUES (?, ?, ?)');
        if (!$stmt) {
            json_response(['success' => false, 'message' => 'DB error'], 500);
        }
        mysqli_stmt_bind_param($stmt, 'sss', $nama, $status, $deskripsi);
        $ok = mysqli_stmt_execute($stmt);
        $newId = $ok ? mysqli_insert_id($koneksi) : null;
        mysqli_stmt_close($stmt);

        if (!$ok) {
            json_response(['success' => false, 'message' => 'Gagal menyimpan data'], 500);
        }

        json_response([
            'success' => true,
            'message' => 'Data berhasil disimpan',
            'id' => $newId,
        ], 201);

    case 'PUT':
        // PUT /api/barang.php?id=1 dengan body JSON
        if (!isset($_GET['id']) || !ctype_digit((string)$_GET['id'])) {
            json_response(['success' => false, 'message' => 'ID tidak valid'], 400);
        }
        $id = (int) $_GET['id'];
        $body = read_json_body();

        $nama = $body['nama_perangkat'] ?? null;
        $status = $body['status'] ?? null;
        $deskripsi = $body['deskripsi'] ?? '';

        if ($nama === null || $status === null) {
            json_response(['success' => false, 'message' => 'nama_perangkat dan status wajib diisi'], 400);
        }

        $stmt = mysqli_prepare($koneksi, 'UPDATE perangkat_it SET nama_perangkat = ?, status = ?, deskripsi = ? WHERE id = ?');
        if (!$stmt) {
            json_response(['success' => false, 'message' => 'DB error'], 500);
        }
        mysqli_stmt_bind_param($stmt, 'sssi', $nama, $status, $deskripsi, $id);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if (!$ok) {
            json_response(['success' => false, 'message' => 'Gagal mengupdate data'], 500);
        }

        json_response(['success' => true, 'message' => 'Data berhasil diperbarui']);

    case 'DELETE':
        // DELETE /api/barang.php?id=1
        if (!isset($_GET['id']) || !ctype_digit((string)$_GET['id'])) {
            json_response(['success' => false, 'message' => 'ID tidak valid'], 400);
        }
        $id = (int) $_GET['id'];

        $stmt = mysqli_prepare($koneksi, 'DELETE FROM perangkat_it WHERE id = ?');
        if (!$stmt) {
            json_response(['success' => false, 'message' => 'DB error'], 500);
        }
        mysqli_stmt_bind_param($stmt, 'i', $id);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if (!$ok) {
            json_response(['success' => false, 'message' => 'Gagal menghapus data'], 500);
        }

        json_response(['success' => true, 'message' => 'Data berhasil dihapus']);

    default:
        json_response([
            'success' => false,
            'message' => 'Method tidak diizinkan',
        ], 405);
}
