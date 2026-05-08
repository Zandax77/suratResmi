<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvitationRecipient extends Model
{
    use HasFactory;

    protected $fillable = [
        'invitation_id',
        'name',
        'letter_number',
        'token',
        'attended_at',
    ];

    protected $casts = [
        'attended_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->token)) {
                $model->token = (string) \Illuminate\Support\Str::uuid();
            }
        });
    }

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }
}
