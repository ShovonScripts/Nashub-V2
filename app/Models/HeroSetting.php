<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSetting extends Model
{
    protected $fillable = [
        'page',
        'title',
        'subtitle',
        'background_image',
    ];

    public function scopeForPage($query, string $page)
    {
        return $query->where('page', $page);
    }
}
