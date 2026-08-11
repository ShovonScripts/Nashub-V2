<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property int $user_id
 * @property int|null $profile_id
 * @property string $file_path
 * @property string $file_type
 * @property string|null $original_name
 * @property string|null $mime_type
 * @property int|null $size
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Profile|null $profile
 */
class Media extends Model
{
    protected $fillable = [
        'user_id',
        'profile_id',
        'file_path',
        'file_type',
        'original_name',
        'mime_type',
        'size',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    public function getUrl()
    {
        return asset('storage/' . $this->file_path);
    }

    public function deleteFile()
    {
        Storage::disk('public')->delete($this->file_path);
    }
}
