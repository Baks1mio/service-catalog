<?php

declare(strict_types=1);

// Класс Service -- модель услуги
class Service
{
    public int $id;
    public string $title;
    public string $description;
    public int $price; 

    public function __construct(int $id, string $title, string $description, int $price)
    {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->price = $price;
    }

    // Преобразовать в массив (для json)
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'price' => $this->price
        ];
    }

    // Создать объект класса Service из массива (как из json)
    public static function fromArray(array $data): Service
    {
        return new Service(
            (int)($data['id'] ?? 0),
            (string)($data['title'] ?? ''),
            (string)($data['description'] ?? ''),
            (int)($data['price'] ?? 0)
        );
    }
}
