<?php

$PHONE_NUMBER_ID = "YOUR_PHONE_NUMBER_ID";
$ACCESS_TOKEN   = "YOUR_ACCESS_TOKEN";

// Your WhatsApp number (with country code, no +)
$to = "91XXXXXXXXXX";   // example: 919876543210

$url = "https://graph.facebook.com/v19.0/$PHONE_NUMBER_ID/messages";

$data = [
    "messaging_product" => "whatsapp",
    "to" => $to,
    "type" => "template",
    "template" => [
        "name" => "hello_world",
        "language" => [
            "code" => "en_US"
        ]
    ]
];

$headers = [
    "Authorization: Bearer $ACCESS_TOKEN",
    "Content-Type: application/json"
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);
curl_close($ch);

echo "<pre>";
print_r($response);
