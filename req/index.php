<?php
header('Content-Type: text/html; charset=utf-8');
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');
session_start();

if (!file_exists("./send.php")) {
    http_response_code(500);
    echo "Konfigurasi hilang";
    exit;
}
include "./send.php";

if (!isset($id_bot) || empty($id_bot) || !isset($telegram_id) || empty($telegram_id)) {
    http_response_code(500);
    echo "Konfigurasi tidak lengkap";
    exit;
}

if (!function_exists('curl_init')) {
    http_response_code(500);
    echo "cURL tidak tersedia";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = isset($_POST['aksi']) ? trim($_POST['aksi']) : 'tidak_diketahui';
    $ip = isset($_POST['ip']) ? trim($_POST['ip']) : 'Tidak diketahui';
    $kota = isset($_POST['kota']) ? trim($_POST['kota']) : 'Tidak diketahui';
    $jenis_perangkat = isset($_POST['jenis']) ? trim($_POST['jenis']) : 'Tidak Diketahui';
    $nama_perangkat = isset($_POST['nama_perangkat']) ? trim($_POST['nama_perangkat']) : '';

    $aksi_bersih = str_replace(['*', '_', '`', '~'], ['\\*', '\\_', '\\`', '\\~'], $aksi);

    // Susun pesan
    $pesan = "Layanan BCA\n\n";
    $pesan .= "Aksi: " . str_replace('_', ' ', ucwords($aksi_bersih, '_')) . "\n\n";
    $pesan .= "IP: {$ip}\n";
    $pesan .= "Kota: {$kota}\n";
    $pesan .= "Perangkat: {$jenis_perangkat}\n";
    if (!empty($nama_perangkat)) {
        $pesan .= "Merek: {$nama_perangkat}\n";
    }

    $api_url = "https://api.telegram.org/bot{$id_bot}/sendMessage";
    $post_data = [
        'chat_id' => $telegram_id,
        'text' => $pesan,
        'parse_mode' => 'Markdown',
        'disable_web_page_preview' => true
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post_data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($error || $http_code !== 200) {
        http_response_code(500);
        echo "Gagal kirim";
    } else {
        echo "OK";
    }
} else {
    http_response_code(405);
    echo "Metode tidak diizinkan";
}
?>