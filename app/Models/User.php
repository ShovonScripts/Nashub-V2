<?php

namespace App\Models;

use App\Notifications\VerifyEmail as VerifyEmailNotification;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Cashier\Billable;
use App\Models\SupportToken;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string $role
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Profile|null $profile
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Application[] $applications
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Payment[] $payments
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\UpdateRequest[] $updateRequests
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Media[] $media
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\BlogPost[] $blogPosts
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\BlogComment[] $blogComments
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\BlogLike[] $blogLikes
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\SupportToken[] $supportTokens
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Addon[] $addons
 */
class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, Billable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'referral_code',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'verification_otp_expires_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function sendEmailVerificationNotification()
    {
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $this->forceFill([
            'verification_otp' => $otp,
            'verification_otp_expires_at' => now()->addMinutes(15),
        ])->save();

        $this->notify(new VerifyEmailNotification($otp));
    }

    public function sendPasswordResetNotification($token)
    {
        $url = route('password.reset', [
            'token' => $token,
            'email' => $this->email,
        ], false);

        $this->notify(new \App\Notifications\PasswordResetNotification($url));
    }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function updateRequests()
    {
        return $this->hasMany(UpdateRequest::class);
    }

    public function media()
    {
        return $this->hasMany(Media::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function blogPosts()
    {
        return $this->hasMany(BlogPost::class, 'author_id');
    }

    public function blogComments()
    {
        return $this->hasMany(BlogComment::class);
    }

    public function blogLikes()
    {
        return $this->hasMany(BlogLike::class);
    }

    public function supportTokens()
    {
        return $this->hasMany(SupportToken::class);
    }

    public function addons()
    {
        return $this->belongsToMany(Addon::class, 'addon_user')
            ->using(AddonUser::class)
            ->withPivot('price_paid', 'payment_id', 'purchased_at')
            ->withTimestamps();
    }

    public function hasAddon(string $key): bool
    {
        return $this->addons()
            ->where('addons.key', $key)
            ->exists();
    }
}
