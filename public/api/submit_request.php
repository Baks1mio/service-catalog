<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

// Обработка POST-заявки (имя, телефон, service_id)
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data)) {
    $data = $_POST;
}

$name = trim((string)($data['name'] ?? ''));
$contact = trim((string)($data['contact'] ?? ''));
$serviceId = isset($data['service_id']) ? (int)$data['service_id'] : null;

if ($name === '' || $contact === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Не указаны имя и/или номер телефона']);
    exit;
}

// Записываем заявку в файл
$dir = realpath(__DIR__ . '/../../data') ?: __DIR__ . '/../../data';
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}
$logFile = $dir . '/requests.log';
$entry = sprintf("[%s] name=%s contact=%s service_id=%s\n", date('c'), $name, $contact, $serviceId ?? 'null');
file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);

// Отвечаем как будто заявка принята
echo json_encode(['ok' => true, 'message' => 'Заявка принята']);
