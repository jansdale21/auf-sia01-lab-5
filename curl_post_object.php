<?php
$url = "https://api.restful-api.dev/objects";
$payload = json_encode([
    "name" => "AUF Student Laptop",
    "data" => [
        "brand" => "Apple",
        "ram" => "32GB",
        "storage" => "1TB SSD",
    ],
]);

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
    CURLOPT_POSTFIELDS => $payload,
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = $response === false ? curl_error($ch) : null;
curl_close($ch);

if ($curlError) {
    die("cURL Error: " . $curlError);
}
if ($httpCode !== 200 && $httpCode !== 201) {
    die("HTTP Error: " . $httpCode);
}

header("Content-Type: application/json");
echo $response;
?>