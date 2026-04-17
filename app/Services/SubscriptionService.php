<?php

namespace App\Services;

use App\Models\Contract;
use App\Models\PriceItem;
use App\Models\Subscription;

class SubscriptionService
{
    public function create(Contract $contract, array $data): Subscription
    {
        $priceItem = PriceItem::findOrFail($data['price_item_id']);

        return $contract->subscriptions()->create([
            'price_item_id' => $priceItem->id,
            'unit_price'    => $data['unit_price'] ?? $priceItem->unit_price,
            'qty'           => $data['qty'] ?? 1,
            'status'        => 'active',
            'notes'         => $data['notes'] ?? null,
        ]);
    }
}
