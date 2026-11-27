<?php
/**
 * api_realtime.php — endpoint polling realtime (JSON)
 *
 * GET  ?page=...&since=<signature sebelumnya>
 *   → { ok, signature, changed, request, stats }
 *
 * Dipakai oleh js/realtime.js di dashboard admin & staff.
 * Perubahan status oleh admin langsung terlihat pada polling berikutnya.
 */

require_once __DIR__ . '/functions.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

if (!current_user()) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'message' => 'Sesi berakhir. Silakan login kembali.']);
    exit;
}

$since     = (string) ($_GET['since'] ?? '');
$signature = realtime_signature();
$stats     = get_stats();
$requestId = (int) ($_SESSION['realtime_request'] ?? 0);

$response = [
    'ok'        => true,
    'signature' => $signature,
    'changed'   => $since !== '' && $since !== $signature,
    'request'   => $requestId ?: null,
    'stats'     => $stats,
    'counts'    => [
        'total'     => $stats['total'],
        'menunggu'  => $stats['menunggu'],
        'disetujui' => $stats['disetujui'],
        'ditolak'   => $stats['ditolak'],
    ],
    'server_time' => date('Y-m-d H:i:s'),
];

echo json_encode($response);
