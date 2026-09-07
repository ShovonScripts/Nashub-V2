<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int $user_id
 * @property string $slug
 * @property string $full_name
 * @property string|null $profession
 * @property string|null $bio
 * @property string|null $phone
 * @property string|null $location
 * @property string $status
 * @property string|null $portfolio_url
 * @property string|null $domain_type
 * @property string|null $custom_domain
 * @property string|null $showcase_image
 * @property bool|null $is_featured
 * @property int $views
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\ProfileSection[] $sections
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Application[] $applications
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\UpdateRequest[] $updateRequests
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Media[] $media
 */
class Profile extends Model
{
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
        ];
    }

    protected $fillable = [
        'user_id',
        'slug',
        'full_name',
        'profession',
        'bio',
        'phone',
        'location',
        'status',
        'portfolio_url',
        'domain_type',
        'custom_domain',
        'showcase_image',
        'is_featured',
        'views',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($profile) {
            if (is_null($profile->slug)) {
                $base = Str::slug($profile->full_name);
                $slug = $base;
                $i = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $base . '-' . $i;
                    $i++;
                }
                $profile->slug = $slug;
            }
        });

        static::saved(function ($profile) {
            Cache::forget("subdomain.{$profile->slug}");
        });

        // Auto-delete the showcase image and all uploaded files whenever a profile is deleted.
        static::deleting(function (Profile $profile) {
            if ($profile->showcase_image && Storage::disk('public')->exists($profile->showcase_image)) {
                Storage::disk('public')->delete($profile->showcase_image);
            }

            foreach ($profile->media()->get() as $media) {
                if ($media->file_path && Storage::disk('public')->exists($media->file_path)) {
                    Storage::disk('public')->delete($media->file_path);
                }
                $media->delete();
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sections()
    {
        return $this->hasMany(ProfileSection::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function updateRequests()
    {
        return $this->hasMany(UpdateRequest::class);
    }

    public function media()
    {
        return $this->hasMany(Media::class);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
