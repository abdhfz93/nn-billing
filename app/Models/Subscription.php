<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subscription extends Model
{
    use SoftDeletes, Auditable;

    protected $fillable = ['contract_id', 'price_item_id', 'unit_price', 'qty', 'status', 'notes'];

    protected $casts = ['unit_price' => 'decimal:2'];

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function priceItem(): BelongsTo
    {
        return $this->belongsTo(PriceItem::class);
    }

    public function extensions(): HasMany
    {
        return $this->hasMany(Extension::class);
    }

    public function agents(): HasMany
    {
        return $this->hasMany(Agent::class);
    }

    public function getMonthlyTotalAttribute(): float
    {
        return (float) $this->unit_price * $this->qty;
    }
}
