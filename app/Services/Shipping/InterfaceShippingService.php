<?php

namespace App\Services\Shipping;

interface InterfaceShippingService
{
    public function getCode();

    public function getCost();

    public function isDefault();
}
