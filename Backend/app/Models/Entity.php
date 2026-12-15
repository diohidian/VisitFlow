<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entity extends Model
{
    protected $fillable = [
        'id',
        'name',
        'type',
        'segment',
        'region',
        'is_active',
    ];

    public $incrementing = false;

    protected $keyType = 'string';
}
