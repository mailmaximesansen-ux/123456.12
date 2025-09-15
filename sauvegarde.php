<?php
// sauvegarde.php
header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);
$dir = __DIR__ . '/sauvegardes';
if (!is_dir($dir)) mkdir($dir);

$action = $data['action'] ?? '';
$affaire = preg_replace('/[^a-zA-Z0-9_-]/', '', $data['affaire'] ?? '');
$file = $dir . "/{$affaire}.json";

if ($action === 'save' && $affaire) {
    file_put_contents($file, json_encode($data['data'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    echo json_encode(['success' => true]);
    exit;
}
if ($action === 'load' && $affaire) {
    if (file_exists($file)) {
        $json = file_get_contents($file);
        echo json_encode(['success' => true, 'data' => json_decode($json, true)]);
    } else {
        echo json_encode(['success' => false, 'data' => null]);
    }
    exit;
}
echo json_encode(['success' => false]);