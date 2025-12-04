<?php
require_once __DIR__ . '/../api/ServiceRepository.php';

$dataPath = realpath(__DIR__ . '/../../data/services.json') ?: __DIR__ . '/../../data/services.json';
$repo = new ServiceRepository($dataPath);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    $repo->delete($id);
}
header('Location: /admin/index.php');
exit;
