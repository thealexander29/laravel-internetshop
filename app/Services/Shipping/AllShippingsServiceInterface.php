<?php

namespace App\Services\Shipping;

use App\Models\Shipping;
use Illuminate\Database\Eloquent\Collection;

interface AllShippingsServiceInterface
{
    public function getShippingServices(): array;

    public function getShippingServiceByCode(string $code): ?AbstractShippingService;

    public function storeShipping(array $data): Shipping|false;

    public function updateShipping(Shipping $shipping, array $data): Shipping;

    public function deleteShipping(Shipping $shipping): bool;

    public function getShippings(): Collection;

    public function getShippingById(int $id): ?Shipping;
}
