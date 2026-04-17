<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PriceItem extends Model
{
    use SoftDeletes, Auditable;

    protected $fillable = ['code', 'name', 'category', 'unit_price', 'unit', 'is_active'];

    protected $casts = ['is_active' => 'boolean', 'unit_price' => 'decimal:2'];

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }
}
