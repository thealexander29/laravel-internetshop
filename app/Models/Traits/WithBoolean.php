<?php

namespace App\Models\Traits;

trait WithBoolean
{
    public const YES_TITLE = 'Да';
    public const NO_TITLE = 'Нет';

    public function getBooleanTitle(bool $value): string
    {
        return $value ? self::YES_TITLE : self::NO_TITLE;
    }
}
