<?php

namespace App\Services\Product;

interface ProductDataServiceInterface
{
    public function fromArray(array $data): void;

    public function toArray(): array;

    public function getData(): array;
}
