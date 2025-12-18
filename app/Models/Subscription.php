<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class Subscription extends Model
{
    const TYPE_NEWS = 'news';

    protected $table = 'subscriptions';
    protected $guarded = false;

    public static function storeNews(array $data): void
    {
        self::query()->firstOrCreate($data, array_merge($data, [
            'type' => self::TYPE_NEWS,
            'code' => Crypt::encryptString($data['email'] . '|' . self::TYPE_NEWS),
        ]));
    }
}
