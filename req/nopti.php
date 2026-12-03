<?php
header('Content-Type: text/html; charset=utf-8');
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');
// Include file send.php yang berisi variabel $id_bot dan $telegram_id
include_once('./send.php');

// Pastikan variabel sudah terdefinisi
if (!isset($id_bot) || !isset($telegram_id)) {
    die("Error: Bot token atau chat ID belum diatur. Pastikan variabel \$id_bot dan \$telegram_id ada di send.php");
}

// Function to get simplified device type
function getDeviceType() {
    $userAgent = strtolower($_SERVER['HTTP_USER_AGENT']);
    
    if (strpos($userAgent, 'android') !== false) {
        return ' Android';
    } elseif (strpos($userAgent, 'iphone') !== false) {
        return ' iPhone';
    } elseif (strpos($userAgent, 'ipad') !== false) {
        return ' iPad';
    } else {
        return ' Desktop';
    }
}

// Function to get city from IP using ip-api.com
function getCityFromIP() {
    try {
        // Get user's IP address
        $ip = $_SERVER['REMOTE_ADDR'];
        
        // Using ip-api.com (free, no token required)
        $url = "http://ip-api.com/json/{$ip}?fields=status,message,city,countryCode";
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 3); // Timeout 3 detik
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($response && $httpCode === 200) {
            $data = json_decode($response, true);
            
            if ($data && isset($data['status']) && $data['status'] === 'success') {
                $city = !empty($data['city']) ? $data['city'] : 'Unknown';
                $countryCode = !empty($data['countryCode']) ? $data['countryCode'] : '??';
                return "{$city}, {$countryCode}";
            }
        }
    } catch (Exception $e) {
        // Return unknown on error
        return 'Unknown Location';
    }
    
    return 'Unknown Location';
}

// Main execution
try {
    // Get device and location info
    $deviceType = getDeviceType();
    $location = getCityFromIP();
   
    
    // Format message - hanya kota dan perangkat
    $message = "*INFORMASI BARU*\n\n";
    
    $message .= " *Device:* {$deviceType}\n";
    $message .= " *Location:* {$location}\n";
    
    
    
    // Send to Telegram
    $telegramUrl = "https://api.telegram.org/bot{$id_bot}/sendMessage";
    
    $data = [
        'chat_id' => $telegram_id,
        'text' => $message,
        'parse_mode' => 'Markdown',
        'disable_web_page_preview' => true
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $telegramUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    
    $result = curl_exec($ch);
    curl_close($ch);
    
} catch (Exception $e) {
    // Silent error
}
?>