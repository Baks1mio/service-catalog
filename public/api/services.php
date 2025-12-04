<?php

declare(strict_types=1);

require_once __DIR__ . '/ServiceRepository.php';

// Указываем путь к data 
$dataPath = realpath(__DIR__ . '/../../data/services.json') ?: __DIR__ . '/../../data/services.json';
$repo = new ServiceRepository($dataPath);

// CORS - удобно для локальной разработки с других origin
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$services = $repo->getAll();
$out = array_map(fn($s) => $s->toArray(), $services);
echo json_encode($out, JSON_UNESCAPED_UNICODE);
