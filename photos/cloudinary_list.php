<?php
/**
 * Proxy serveur vers l'Admin API Cloudinary.
 * Retourne toutes les images du compte (avec leurs tags) en JSON.
 * max_results=500 couvre une galerie perso sans pagination.
 */
require_once '../config.php';

header('Content-Type: application/json');

$url = sprintf(
    'https://api.cloudinary.com/v1_1/%s/resources/image?max_results=500&tags=true',
    CLOUDINARY_CLOUD_NAME
);

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_USERPWD        => CLOUDINARY_API_KEY . ':' . CLOUDINARY_API_SECRET,
    CURLOPT_TIMEOUT        => 10,
]);
$body      = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_err  = curl_error($ch);
curl_close($ch);

if ($curl_err) {
    http_response_code(502);
    echo json_encode(['error' => "cURL : $curl_err"]);
    exit;
}

http_response_code($http_code);
echo $body;
