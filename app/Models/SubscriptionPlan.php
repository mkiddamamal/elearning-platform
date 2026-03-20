<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    protected $fillable = ['name', 'price', 'duration_days'];

    protected $casts = ['price' => 'decimal:2'];

    public function subscriptions() { return $this->hasMany(UserSubscription::class, 'plan_id'); }
}
