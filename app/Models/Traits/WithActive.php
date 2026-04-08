<?php

namespace App\Models\Traits;

trait WithActive
{
    public const ACTIVE_TITLE = 'Активен';
    public const INACTIVE_TITLE = 'Не активен';

    public function getActiveTitleAttribute(): string
    {
        return $this->active ? self::ACTIVE_TITLE : self::INACTIVE_TITLE;
    }
}
