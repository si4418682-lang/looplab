<?php
$apiKey = "AIzaSyDG8Tr5vld_3TfhWekZ2eqlg3j9oW_XFO8";
$url = "https://generativelanguage.googleapis.com/v1beta/models?key=" . $apiKey;
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$resp = curl_exec($ch);
curl_close($ch);
$data = json_decode($resp, true);
foreach ($data['models'] as $m) {
    echo $m['name'] . "\n";
}
