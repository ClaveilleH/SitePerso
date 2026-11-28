<?php
/**
 * Proxy serveur vers l'Admin API Cloudinary.
 * - Filtre tous les champs GPS avant d'envoyer la réponse au navigateur.
 * - Met le résultat en cache fichier (TTL : CACHE_TTL secondes) pour préserver le quota Admin API.
 */
require_once '../config.php';

header('Content-Type: application/json');

// ── Cache ────────────────────────────────────────────────────────────────────
// Stocké dans /tmp : jamais accessible depuis le web, aucune création de dossier requise.
const CACHE_TTL  = 3600; // secondes — ajuste selon la fréquence de tes uploads
$cacheFile = sys_get_temp_dir() . '/cloudinary_gallery_' . CLOUDINARY_CLOUD_NAME . '.json';

if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < CACHE_TTL) {
    readfile($cacheFile);
    exit;
}

// ── Appel Admin API ──────────────────────────────────────────────────────────
$url = sprintf(
    'https://api.cloudinary.com/v1_1/%s/resources/image?max_results=500&tags=true&image_metadata=true',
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

if ($http_code !== 200) {
    http_response_code($http_code);
    echo $body;
    exit;
}

// ── Filtrage GPS ─────────────────────────────────────────────────────────────
// On retire tout champ dont la clé commence par "GPS" (insensible à la casse).
// Les champs sont supprimés de la réponse serveur — ils n'atteignent jamais le navigateur.
$data = json_decode($body, true);
foreach ($data['resources'] as &$resource) {
    if (!empty($resource['image_metadata'])) {
        $resource['image_metadata'] = array_filter(
            $resource['image_metadata'],
            fn($key) => stripos($key, 'GPS') === false,
            ARRAY_FILTER_USE_KEY
        );
    }
}
unset($resource); // libère la référence
$filtered = json_encode($data);

// ── Écriture du cache ────────────────────────────────────────────────────────
file_put_contents($cacheFile, $filtered, LOCK_EX);

echo $filtered;
