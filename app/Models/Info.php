<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // 👈 This is key!
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Info extends Authenticatable // ✅ Extends the full User/Authenticatable class
{
    use HasFactory;

    protected $table = 'info';

    protected $fillable = [
        'name',
        'email',
        'password',
        'cv_json',
        'cv_xml'
    ];

    protected $casts = [
        'cv_json' => 'array',
    ];

    // ⚠️ Since you store passwords in PLAIN TEXT, override this
    public function getAuthPassword()
    {
        return $this->password;
    }
}