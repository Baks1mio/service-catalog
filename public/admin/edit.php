<?php

require_once __DIR__ . '/../api/ServiceRepository.php';

$dataPath = realpath(__DIR__ . '/../../data/services.json') ?: __DIR__ . '/../../data/services.json';
$repo = new ServiceRepository($dataPath);

$action = $_SERVER['REQUEST_METHOD'] === 'POST' ? 'post' : 'get';
$errors = [];
$editing = null;

if ($action === 'get' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $editing = $repo->find($id);
}

if ($action === 'post') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : null;
    $title = trim((string)($_POST['title'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));
    $price = (int)($_POST['price'] ?? 0);

    if ($title === '') $errors[] = 'Название обязательно';
    if ($price <= 0) $errors[] = 'Цена должна быть положительным числом';

    if (empty($errors)) {
        if ($id) {
            $updated = $repo->update($id, ['title'=>$title, 'description'=>$description, 'price'=>$price]);
            header('Location: /admin/index.php');
            exit;
        } else {
            $added = $repo->add(['title'=>$title, 'description'=>$description, 'price'=>$price]);
            header('Location: /admin/index.php');
            exit;
        }
    }
}

?>

<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <title><?= $editing ? 'Редактировать' : 'Добавить' ?> услугу</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <div class="container">
    <h1><?= $editing ? 'Редактировать' : 'Добавить' ?> услугу</h1>
    <?php if ($errors): ?>
      <div class="error"><?= implode('<br>', array_map('htmlspecialchars', $errors)) ?></div>
    <?php endif; ?>
    <form method="post">
      <?php if ($editing): ?>
        <input type="hidden" name="id" value="<?= htmlspecialchars($editing->id) ?>">
      <?php endif; ?>
      <label>
        Название:<br>
        <input type="text" name="title" value="<?= htmlspecialchars($editing?->title ?? '') ?>">
      </label><br>
      <label>
        Описание:<br>
        <textarea name="description" rows="6"><?= htmlspecialchars($editing?->description ?? '') ?></textarea>
      </label><br>
      <label>
        Цена (целое число, руб):<br>
        <input type="text" name="price" value="<?= htmlspecialchars($editing?->price ?? '') ?>">
      </label><br>
      <button type="submit">Сохранить</button>
      <a href="/admin/index.php">Отмена</a>
    </form>
  </div>
</body>
</html>
