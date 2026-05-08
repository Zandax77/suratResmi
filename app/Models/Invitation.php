<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invitation extends Model
{
    use HasFactory;

    protected $fillable = [
        'logo',
        'letter_number_format',
        'start_number',
        'letterhead',
        'recipient',
        'subject',
        'event_date',
        'location',
        'description',
        'footer',
        'signature_name',
        'signature_nip',
    ];

    protected $casts = [
        'event_date' => 'datetime',
    ];

    public function recipients()
    {
        return $this->hasMany(InvitationRecipient::class);
    }
}
