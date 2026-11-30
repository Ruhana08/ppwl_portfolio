<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
    ];

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function skills()
    {
        return $this->hasMany(Skill::class);
    }

    protected static function booted(): void
    {
        $forget = function () {
            Cache::forget('portfolio.categories');
            Cache::forget('portfolio.featured'); // card memuat nama kategori
            Cache::forget('portfolio.skills');   // skills juga with('category')
        };

        static::saved($forget);
        static::deleted($forget);
    }
}