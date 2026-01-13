<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Zone extends Model
{
    protected $guarded = ['id'];

    public function properties(): HasMany
    {
        return $this->hasMany(Property::class, 'zone_id');
    }
}