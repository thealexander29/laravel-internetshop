<?php

namespace App\Models;

use App\Models\Traits\WithActive;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Banner extends Model
{
    use WithActive;

    const TYPE_MAIN = 'main';
    const TYPE_SECTION_SQUARE = 'section_square';
    const TYPE_SECTION_RECTANGLE = 'section_rectangle';

    protected $table = 'banners';
    protected $guarded = false;

    static function getTypes(): array
    {
        return [
            self::TYPE_MAIN              => self::TYPE_MAIN,
            self::TYPE_SECTION_SQUARE    => self::TYPE_SECTION_SQUARE,
            self::TYPE_SECTION_RECTANGLE => self::TYPE_SECTION_RECTANGLE,
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
