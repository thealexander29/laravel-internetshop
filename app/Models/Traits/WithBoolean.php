<?php

namespace App\Models\Traits;

trait WithBoolean
{
    const YES_TITLE = 'Да';
    const NO_TITLE = 'Нет';

    public function getBooleanTitle(bool $value): string
    {
        return $value ? self::YES_TITLE : self::NO_TITLE;
    }
}
