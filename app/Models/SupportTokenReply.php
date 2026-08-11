<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property int $support_token_id
 * @property string $sender_type
 * @property int $sender_id
 * @property string $message
 * @property string|null $attachment_path
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\SupportToken $token
 */
class SupportTokenReply extends Model
{
    use HasFactory, SoftDeletes;

    const SENDER_USER = 'user';
    const SENDER_ADMIN = 'admin';

    protected $fillable = [
        'support_token_id',
        'sender_type',
        'sender_id',
        'message',
        'attachment_path',
    ];

    protected static function booted(): void
    {
        static::deleting(function (SupportTokenReply $reply) {
            if ($reply->attachment_path) {
                Storage::disk('public')->delete($reply->attachment_path);
            }
        });
    }

    public function token()
    {
        return $this->belongsTo(SupportToken::class, 'support_token_id');
    }
}