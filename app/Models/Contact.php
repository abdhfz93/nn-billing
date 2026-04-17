<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model
{
    use SoftDeletes, Auditable;

    protected $fillable = ['customer_id', 'type', 'name', 'email', 'phone', 'designation'];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
