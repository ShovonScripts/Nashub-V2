<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $user_id
 * @property int $profile_id
 * @property string $status
 * @property string|null $admin_notes
 * @property string|null $previous_profile_status
 * @property \Illuminate\Support\Carbon|null $submitted_at
 * @property \Illuminate\Support\Carbon|null $reviewed_at
 * @property string|null $build_status
 * @property \Illuminate\Support\Carbon|null $build_started_at
 * @property \Illuminate\Support\Carbon|null $build_completed_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Profile $profile
 */
class Application extends Model
{
    use SoftDeletes;

    const STATUS_SUBMITTED = 'submitted';
    const STATUS_UNDER_REVIEW = 'under_review';
    const STATUS_APPROVED = 'approved';
    const STATUS_PUBLISHED = 'published';
    const STATUS_REVISION_REQUESTED = 'revision_requested';
    const STATUS_REJECTED = 'rejected';

    public static array $activeStatuses = [
        self::STATUS_SUBMITTED,
        self::STATUS_UNDER_REVIEW,
        self::STATUS_APPROVED,
        self::STATUS_PUBLISHED,
    ];

    protected $fillable = [
        'user_id',
        'profile_id',
        'status',
        'admin_notes',
        'previous_profile_status',
        'submitted_at',
        'reviewed_at',
        'build_status',
        'build_started_at',
        'build_completed_at',
        'design_preferences',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'build_started_at' => 'datetime',
        'build_completed_at' => 'datetime',
        'design_preferences' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    public function getStatusLevelAttribute(): int
    {
        $order = [
            self::STATUS_SUBMITTED => 0,
            self::STATUS_UNDER_REVIEW => 1,
            self::STATUS_APPROVED => 2,
            self::STATUS_PUBLISHED => 3,
        ];

        if ($this->status === self::STATUS_REVISION_REQUESTED) return 1;
        if ($this->status === self::STATUS_REJECTED) return -1;

        return $order[$this->status] ?? -1;
    }
}
