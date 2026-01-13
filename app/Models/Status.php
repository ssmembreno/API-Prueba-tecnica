<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Status extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'is_closed' => 'boolean',
    ];

    public function operations(): HasMany
    {
        return $this->hasMany(Operation::class);
    }
}
