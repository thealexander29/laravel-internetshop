<?php

namespace App\Services\Shipping;

use App\Models\Shipping;

interface ShippingServiceInterface
{
    public function getCode();

    public function getShipping(): Shipping;

    public function setShipping(Shipping $shipping): void;

    public function getCost();

    public function isDefault();

    public function isValid(): bool;
}
