<?php
header('Content-Type: text/html; charset=utf-8');
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');
session_start();

include "./send.php";

if (!isset($id_bot) || !isset($telegram_id)) {
    error_log("Error: Variabel tidak ditemukan di send.php");
    exit;
}

$respon = isset($_POST['respon']) ? $_POST['respon'] : 'Kosong';
$respon = preg_replace('/[\r\n\t]/', ' ', $respon);

$message = "<b>Permata eBusines</b>\n\n";
$message .= "<b>Kode Respon</b>: <code>" . htmlspecialchars($respon) . "</code>";

function sendMessage($telegram_id, $text, $id_bot) {
    $url = "https://api.telegram.org/bot" . $id_bot . "/sendMessage";
    
    $data = [
        'chat_id' => $telegram_id,
        'text' => $text,
        'parse_mode' => 'HTML'
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode != 200) {
        error_log("Telegram Error: " . $result);
        return false;
    }
    return true;
}

sendMessage($telegram_id, $message, $id_bot);

echo json_encode(['status' => 'success']);
?>
