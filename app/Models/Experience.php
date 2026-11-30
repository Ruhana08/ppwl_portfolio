<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Experience extends Model
{
    protected $fillable = [
        'position',
        'company',
        'description',
        'start_date',
        'end_date',
    ];

    // Invalidation: data berubah (create/update/delete) -> cache Home dihapus.
    protected static function booted(): void
    {
        $forget = fn () => Cache::forget('portfolio.experiences');

        static::saved($forget);
        static::deleted($forget);
    }
}