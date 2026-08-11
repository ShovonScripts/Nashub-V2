<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $profile_id
 * @property string $section_type
 * @property array $content
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Profile $profile
 */
class ProfileSection extends Model
{
    protected $fillable = [
        'profile_id',
        'section_type',
        'content',
        'order',
    ];

    protected $casts = [
        'content' => 'array',
    ];

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }
}
