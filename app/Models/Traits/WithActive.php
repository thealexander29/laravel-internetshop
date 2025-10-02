<?php

namespace App\Models\Traits;

trait WithActive
{
    const ACTIVE_TITLE = 'Активен';
    const INACTIVE_TITLE = 'Не активен';

    public function getActiveTitleAttribute(): string
    {
        return $this->active ? self::ACTIVE_TITLE : self::INACTIVE_TITLE;
    }
}
