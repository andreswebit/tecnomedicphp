<?php
// includes/whatsapp.php - META CLOUD API

define('META_TOKEN', 'EAAVNZAdKJt4YBSZBwWw1oRpeKiSHwmEqClrkP2125NKw5ZAZBumBPuUjO2ncqubhG6sVGruj6hkSaWjQHoBlqhT2whHZCJm4slBXwyB3ABOldWEmchsxX65AXZCikswFM1TXrG9F9j3xJdcdZCgZAX8wBKUk65MZC6AGhCVHWBSKxdFLT76HYxZCwZA7LxZB8Vj7BD8u1WOvZAQB2TZBxMSr15ZCsV8r3gNgHDgRTlihnTdPmRYfCy92NJp9BkGeS43zV2srj3Ed33ZBTDDkG09edoKAPnJZA');
define('META_PHONE_ID', '1470888472772235');

function formatear_wa(string $tel): string {
    $d = preg_replace('/\D/', '', $tel);
    if (str_starts_with($d, '54')) {
        if (!str_starts_with($d, '549')) $d = '549' . substr($d, 2);
    } elseif (str_starts_with($d, '0')) {
        $d = '549' . substr($d, 1);
    } else {
        $d = '549' . $d;
    }
    return "whatsapp:+$d";
}

function enviar_whatsapp(string $to, string $msg): bool {
    // Meta quiere solo números, sin whatsapp: ni +
    $to = preg_replace('/\D/', '', $to);
    // Normalizar Argentina: 3794123456 -> 5493794123456
    if (str_starts_with($to, '549')) {
        // ya esta bien
    } elseif (str_starts_with($to, '54')) {
        $to = '549' . substr($to, 2);
    } elseif (str_starts_with($to, '0')) {
        $to = '549' . substr($to, 1);
    } else {
        $to = '549' . $to;
    }

    $url = "https://graph.facebook.com/v25.0/" . META_PHONE_ID . "/messages";


     
    $data = [
        "messaging_product" => "whatsapp",
        "recipient_type" => "individual",
        "to" => $to,
        "type" => "text",
        "text" => ["preview_url" => false, "body" => $msg]
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer " . META_TOKEN,
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    $resp = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($code != 200) {
        file_put_contents(__DIR__ . '/../bot/debug.log', date('Y-m-d H:i:s') . " META ERROR $code: $resp\n", FILE_APPEND);
        return false;
    }
    return true;
}
?>