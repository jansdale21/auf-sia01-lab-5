<?php
$url = "https://api.restful-api.dev/objects/ff8081819c5368bb019c6222fc9d1371";
$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => "DELETE",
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
