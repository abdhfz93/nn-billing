<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubscriptionRequest;
use App\Models\Contract;
use App\Models\PriceItem;
use App\Services\SubscriptionService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class SubscriptionController extends Controller
{
    public function __construct(private readonly SubscriptionService $subscriptionService) {}

    public function create(Contract $contract): Response
    {
        $this->authorize('update', $contract);

        return Inertia::render('Subscriptions/Create', [
            'contract'    => $contract->load('customer'),
            'price_items' => PriceItem::where('is_active', true)->get(),
        ]);
    }

    public function store(StoreSubscriptionRequest $request, Contract $contract): RedirectResponse
    {
        $this->subscriptionService->create($contract, $request->validated());
        return redirect()->route('contracts.show', $contract)->with('success', 'Subscription added.');
    }
}
