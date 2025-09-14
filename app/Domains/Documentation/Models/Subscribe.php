<?php

namespace App\Domains\Documentation\Models;

use App\Domains\User\Models\Developer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscribe extends Model
{
    protected $fillable = [
        'developer_id',
        'package_id',
        'start',
        'end',
        'remaining',
    ];

    public function developer(): BelongsTo
    {
        return $this->belongsTo(Developer::class);
    }
    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }
}
