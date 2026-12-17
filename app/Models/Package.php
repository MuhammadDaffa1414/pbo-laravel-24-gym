<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    protected $fillable = ['name', 'duration_days', 'price', 'description', 'plan_type'];

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }
}
