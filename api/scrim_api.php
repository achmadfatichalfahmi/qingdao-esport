<?php
header('Content-Type: application/json');
session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized. Silakan login.']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$scrims = readJson('scrims.json');

switch ($method) {
    case 'GET':
        $showTrash = isset($_GET['trash']) && $_GET['trash'] == '1';
        $filtered = array_filter($scrims, function ($item) use ($showTrash) {
            return $showTrash ? ($item['deleted_at'] ?? null) !== null : ($item['deleted_at'] ?? null) === null;
        });
        echo json_encode(['status' => 'success', 'data' => array_values($filtered)]);
        break;

    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        if (empty(trim($input['opponent'] ?? '')) || empty($input['date'] ?? '') || empty($input['time'] ?? '')) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Lawan, tanggal, dan waktu wajib diisi!']);
            exit;
        }
        $newId = count($scrims) > 0 ? max(array_column($scrims, 'id')) + 1 : 1;
        $newScrim = [
            'id' => $newId,
            'opponent' => htmlspecialchars(trim($input['opponent'])),
            'date' => $input['date'],
            'time' => $input['time'],
            'format' => $input['format'] ?? 'BO3',
            'status' => $input['status'] ?? 'Terjadwal',
            'notes' => htmlspecialchars(trim($input['notes'] ?? '')),
            'deleted_at' => null
        ];
        $scrims[] = $newScrim;
        writeJson('scrims.json', $scrims);
        http_response_code(201);
        echo json_encode(['status' => 'success', 'message' => 'Jadwal scrim ditambahkan', 'data' => $newScrim]);
        break;

    case 'PUT':
        $input = json_decode(file_get_contents('php://input'), true);
        $id = $input['id'] ?? null;
        if (!$id || empty(trim($input['opponent'] ?? ''))) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap untuk update.']);
            exit;
        }
        $found = false;
        foreach ($scrims as &$s) {
            if ($s['id'] == $id && ($s['deleted_at'] ?? null) === null) {
                $s['opponent'] = htmlspecialchars(trim($input['opponent']));
                $s['date'] = $input['date'];
                $s['time'] = $input['time'];
                $s['format'] = $input['format'];
                $s['status'] = $input['status'];
                $s['notes'] = htmlspecialchars(trim($input['notes'] ?? ''));
                $found = true;
                break;
            }
        }
        if (!$found) {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'Jadwal scrim tidak ditemukan.']);
            exit;
        }
        writeJson('scrims.json', $scrims);
        echo json_encode(['status' => 'success', 'message' => 'Jadwal scrim diperbarui']);
        break;

    case 'PATCH':
        // Restore dari Soft Delete
        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'ID diperlukan.']);
            exit;
        }
        $found = false;
        foreach ($scrims as &$s) {
            if ($s['id'] == $id && ($s['deleted_at'] ?? null) !== null) {
                $s['deleted_at'] = null;
                $found = true;
                break;
            }
        }
        if (!$found) {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'Data di arsip tidak ditemukan.']);
            exit;
        }
        writeJson('scrims.json', $scrims);
        echo json_encode(['status' => 'success', 'message' => 'Jadwal scrim berhasil dipulihkan!']);
        break;

    case 'DELETE':
        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'ID diperlukan.']);
            exit;
        }
        $found = false;
        foreach ($scrims as &$s) {
            if ($s['id'] == $id && ($s['deleted_at'] ?? null) === null) {
                $s['deleted_at'] = date('Y-m-d H:i:s');
                $found = true;
                break;
            }
        }
        if (!$found) {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan.']);
            exit;
        }
        writeJson('scrims.json', $scrims);
        echo json_encode(['status' => 'success', 'message' => 'Jadwal dipindahkan ke Arsip (Soft Delete)']);
        break;

    default:
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'HTTP Method tidak diizinkan']);
}