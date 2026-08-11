<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $admin_id
 * @property string $note
 * @property string $notable_type
 * @property int $notable_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $admin
 * @property-read \Illuminate\Database\Eloquent\Model $notable
 */
class AdminNote extends Model
{
    protected $fillable = ['admin_id', 'note', 'notable_type', 'notable_id'];

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function notable()
    {
        return $this->morphTo();
    }
}
