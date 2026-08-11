<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $user_id
 * @property int $profile_id
 * @property string $request_type
 * @property string $description
 * @property string $status
 * @property string|null $admin_notes
 * @property bool $is_free_update
 * @property string|null $billing_period
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Profile $profile
 */
class UpdateRequest extends Model
{
    use SoftDeletes;

    const STATUS_PENDING = 'pending';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_COMPLETED = 'completed';
    const STATUS_REJECTED = 'rejected';
    const STATUS_APPROVED = 'approved';

    const TYPE_UPDATE = 'update';
    const TYPE_MINOR_UPDATE = 'minor_update';
    const TYPE_MAJOR_UPDATE = 'major_update';

    protected $fillable = [
        'user_id',
        'profile_id',
        'request_type',
        'description',
        'status',
        'admin_notes',
        'is_free_update',
        'billing_period',
    ];

    protected function casts(): array
    {
        return [
            'is_free_update' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }
}
