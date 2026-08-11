<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $token_number
 * @property int $user_id
 * @property string $subject
 * @property string $category
 * @property string $priority
 * @property string $status
 * @property string|null $last_reply_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\User $user
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\SupportTokenReply[] $replies
 */
class SupportToken extends Model
{
    use HasFactory, SoftDeletes;

    const STATUS_OPEN = 'open';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_RESOLVED = 'resolved';
    const STATUS_CLOSED = 'closed';

    const PRIORITY_LOW = 'low';
    const PRIORITY_MEDIUM = 'medium';
    const PRIORITY_HIGH = 'high';

    const CATEGORY_BILLING = 'Billing';
    const CATEGORY_TECHNICAL = 'Technical';
    const CATEGORY_ACCOUNT = 'Account';
    const CATEGORY_OTHER = 'Other';

    const SENDER_USER = 'user';
    const SENDER_ADMIN = 'admin';

    protected $fillable = [
        'token_number',
        'user_id',
        'subject',
        'category',
        'priority',
        'status',
        'last_reply_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function replies()
    {
        return $this->hasMany(SupportTokenReply::class)->oldest();
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}