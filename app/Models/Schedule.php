<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $primaryKey = 'date';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'date', 'kantorPagi', 'kantorMalam', 'pendawaPagi', 'pendawaMalam', 'kentenMalam', 'libur'
    ];

    protected $casts = [
        'kantorPagi' => 'array',
        'kantorMalam' => 'array',
        'pendawaPagi' => 'array',
        'pendawaMalam' => 'array',
        'kentenMalam' => 'array',
        'libur' => 'array',
    ];
}