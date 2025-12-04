<?php

require_once __DIR__ . '/../api/ServiceRepository.php';

$dataPath = realpath(__DIR__ . '/../../data/services.json') ?: __DIR__ . '/../../data/services.json';
$repo = new ServiceRepository($dataPath);

$services = $repo->getAll();

?>

<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <title>Админка - Услуги</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <div class="container">
    <h1>Админка - Услуги</h1>
    <p><a href="/admin/edit.php">Добавить новую услугу</a> | <a href="/">К сайту</a></p>

    <table border="1" cellpadding="6" cellspacing="0">
      <thead><tr><th>id</th><th>Название</th><th>Цена</th><th>Действия</th></tr></thead>
      <tbody>
        <?php foreach ($services as $s): ?>
          <tr>
            <td><?= htmlspecialchars($s->id) ?></td>
            <td><?= htmlspecialchars($s->title) ?></td>
            <td><?= number_format($s->price, 0, '.', ' ') ?> ₽</td>
            <td>
              <a href="/admin/edit.php?id=<?= $s->id ?>">Ред.</a>
              |
              <a href="/admin/delete.php?id=<?= $s->id ?>" onclick="return confirm('Удалить?')">Удалить</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

  </div>
</body>
</html>
