<?php
$url = "https://api.restful-api.dev/objects/ff8081819c5368bb019c6211d4861365";
$payload = json_encode([
    "name" => "Updated Student Laptop",
    "data" => [
        "brand" => "Dell",
        "ram" => "32GB",
        "storage" => "1TB SSD",
    ],
]);

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => "PUT",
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
if ($httpCode !== 200) {
    die("HTTP Error: " . $httpCode);
}

header("Content-Type: application/json");
echo $response;
?>


