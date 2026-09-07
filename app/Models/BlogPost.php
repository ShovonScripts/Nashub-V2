<?php

namespace App\Models;

use Database\Factories\BlogPostFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $title
 * @property string|null $slug
 * @property string $content
 * @property string|null $excerpt
 * @property string|null $featured_image
 * @property int $author_id
 * @property string $status
 * @property string|null $meta_title
 * @property string|null $meta_description
 * @property string|null $meta_keywords
 * @property string|null $og_title
 * @property string|null $og_description
 * @property string|null $og_image
 * @property string|null $canonical_url
 * @property \Illuminate\Support\Carbon|null $published_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $author
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\BlogComment[] $comments
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\BlogComment[] $allComments
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\BlogLike[] $likes
 */
class BlogPost extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'slug',
        'content',
        'excerpt',
        'featured_image',
        'author_id',
        'status',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_title',
        'og_description',
        'og_image',
        'canonical_url',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    protected static function booted()
    {
        static::creating(function ($post) {
            if (is_null($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
        });

        // Auto-delete images owned by this post when it is removed.
        static::deleting(function (BlogPost $post) {
            foreach ([$post->featured_image, $post->og_image] as $path) {
                if ($path && Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }

            if ($post->content && preg_match_all('#(?:/storage/)?(blog/images/[A-Za-z0-9_./-]+)#', $post->content, $matches)) {
                foreach (array_unique($matches[1]) as $inline) {
                    // Keep the file if any other post still references it
                    // (editor images can be copy/pasted between posts).
                    $stillReferenced = static::whereKeyNot($post->getKey())
                        ->where('content', 'like', '%'.$inline.'%')
                        ->exists();

                    if (! $stillReferenced && Storage::disk('public')->exists($inline)) {
                        Storage::disk('public')->delete($inline);
                    }
                }
            }
        });
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function comments()
    {
        return $this->hasMany(BlogComment::class)->where('status', 'approved');
    }

    public function allComments()
    {
        return $this->hasMany(BlogComment::class);
    }

    public function likes()
    {
        return $this->hasMany(BlogLike::class);
    }

    public function isLikedBy($user)
    {
        if (!$user) return false;
        return $this->likes()->where('user_id', $user->id)->exists();
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')->whereNotNull('published_at');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function getFeaturedImageUrlAttribute(): ?string
    {
        if (!$this->featured_image) return null;
        $path = str_starts_with($this->featured_image, 'storage/')
            ? $this->featured_image
            : 'storage/' . $this->featured_image;
        return asset($path);
    }

    public function getOgImageUrlAttribute(): ?string
    {
        if (!$this->og_image) return null;
        $path = str_starts_with($this->og_image, 'storage/')
            ? $this->og_image
            : 'storage/' . $this->og_image;
        return asset($path);
    }
}
