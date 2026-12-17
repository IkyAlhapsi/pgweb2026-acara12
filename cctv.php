
<?php

header('Content-Type: application/json; charset=utf-8');

$url = 'http://localhost:8080/geoserver/PGWEB_ACARA12/ows'
    . '?service=WFS'
    . '&version=1.0.0'
    . '&request=GetFeature'
    . '&typeName=PGWEB_ACARA12:cctv_samarinda'
    . '&outputFormat=application/json';

$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 5,
    CURLOPT_TIMEOUT => 15
]);

$data = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

if ($data === false || $status !== 200) {
    http_response_code(502);

    echo json_encode([
        'error' => 'Gagal mengambil data GeoServer'
    ]);

    exit;
}

echo $data;
