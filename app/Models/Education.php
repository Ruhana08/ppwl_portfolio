<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Education extends Model
{
    protected $table = 'educations';

    protected $fillable = [
        'institution',
        'degree',
        'field_of_study',
        'description',
        'start_date',
        'end_date',
    ];

    protected static function booted(): void
    {
        $forget = fn () => Cache::forget('portfolio.educations');

        static::saved($forget);
        static::deleted($forget);
    }
}