<?php

namespace App\Services\Color;

use App\Models\Color;

interface ColorServiceInterface
{
    public function storeColor(array $data): Color|false;

    public function updateColor(array $data): Color;

    public function deleteColor(): bool;
}
