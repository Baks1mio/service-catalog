<?php

declare(strict_types=1);

require_once __DIR__ . '/Service.php';

// Простейший репозиторий, который работает с JSON-файлом.
class ServiceRepository
{
    private string $dataPath;

    public function __construct(string $dataPath)
    {
        $this->dataPath = $dataPath;
    }

    // Получить все услуги (возвращается массив экземпялров класса Service)
    public function getAll(): array
    {
        $arr = $this->readFile();
        $res = [];
        foreach ($arr as $item) {
            $res[] = Service::fromArray($item);
        }
        return $res;
    }

    // Найти услугу по id
    public function find(int $id): ?Service
    {
        foreach ($this->getAll() as $s) {
            if ($s->id === $id) {
                return $s;
            }
        }
        return null;
    }

    // Добавить услугу. Возвращает добавленный объект с новым id
    public function add(array $data): Service
    {
        $all = $this->readFile();
        $ids = array_map(fn($x) => (int)$x['id'], $all);
        $nextId = $ids ? max($ids) + 1 : 1;

        $record = [
            'id' => $nextId,
            'title' => (string)($data['title'] ?? ''),
            'description' => (string)($data['description'] ?? ''),
            'price' => (int)($data['price'] ?? 0)
        ];

        $all[] = $record;
        $this->writeFile($all);

        return Service::fromArray($record);
    }

    // Обновить существующую услугу
    public function update(int $id, array $data): ?Service
    {
        $all = $this->readFile();
        $found = false;
        foreach ($all as &$item) {
            if ((int)$item['id'] === $id) {
                $item['title'] = (string)($data['title'] ?? $item['title']);
                $item['description'] = (string)($data['description'] ?? $item['description']);
                $item['price'] = (int)($data['price'] ?? $item['price']);
                $found = true;
                break;
            }
        }
        unset($item); // удаляем ссылку на последний элемент массива для безопасности
        if (!$found) {
            return null;
        }
        $this->writeFile($all);
        return $this->find($id);
    }

    // Удалить услугу
    public function delete(int $id): bool
    {
        $all = $this->readFile();
        $new = array_values(array_filter($all, fn($x) => (int)$x['id'] !== $id));
        if (count($new) === count($all)) {
            // ничего не удалилось
            return false;
        }
        $this->writeFile($new);
        return true;
    }

    // Прочитать JSON-файл и вернуть массив
    private function readFile(): array
    {
        // data path может быть вне public (мы передаём относительный путь)
        if (!file_exists($this->dataPath)) {
            return [];
        }
        $json = file_get_contents($this->dataPath);
        $arr = json_decode($json, true);
        return is_array($arr) ? $arr : [];
    }

    // Записать массив в JSON-файл (с блокировкой)
    private function writeFile(array $data): void
    {
        $dir = dirname($this->dataPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        $handle = fopen($this->dataPath, 'wb');
        if ($handle === false) {
            throw new RuntimeException("Не удалось открыть файл для записи");
        }
        // Блокировка в данном случае не обязательна, но всё-равно полезна
        if (!flock($handle, LOCK_EX)) {
            fclose($handle);
            throw new RuntimeException("Не удалось эксклюзивно заблокировать файл");
        }
        fwrite($handle, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        fflush($handle);
        flock($handle, LOCK_UN);
        fclose($handle);
    }
}
