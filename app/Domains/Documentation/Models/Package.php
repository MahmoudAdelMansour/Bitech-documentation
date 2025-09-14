<?php

namespace App\Domains\Documentation\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'limited',
        'is_active',
        'price',
    ];
}
