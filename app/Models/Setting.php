<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'letterhead',
        'logo_path',
        'signature_name',
        'signature_nip',
        'footer',
    ];

    /**
     * Helper to get the first (and only) settings record, or a new instance if none exists.
     */
    public static function getFirst()
    {
        return self::first() ?? new self();
    }
}
