<?php

declare(strict_types=1);

require_once __DIR__ . '/ServiceRepository.php';

$dataPath = realpath(__DIR__ . '/../../data/services.json') ?: __DIR__ . '/../../data/services.json';
$repo = new ServiceRepository($dataPath);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

// id может быть передан и GET/POST
$id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);
if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'ID не найден или имеет некорректное значение']);
    exit;
}

$service = $repo->find($id);
if (!$service) {
    http_response_code(404);
    echo json_encode(['error' => "Услуга с ID={$id} не найдена"]);
    exit;
}

echo json_encode($service->toArray(), JSON_UNESCAPED_UNICODE);
