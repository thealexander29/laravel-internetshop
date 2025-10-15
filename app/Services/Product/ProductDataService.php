<?php

namespace App\Services\Product;

class ProductDataService implements ProductDataServiceInterface
{
    private array $data = [];

    public function __construct(?array $data = [])
    {
        if (empty($data) === false) {
            $this->fromArray($data);
        }
    }

    public function fromArray(array $data): void
    {
        $this->data = $data;
    }

    public function toArray(): array
    {
        return [
            'data' => $this->data,
        ];
    }

    public function getData(): array
    {
        return $this->data;
    }
}
