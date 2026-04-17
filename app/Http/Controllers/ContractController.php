<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContractRequest;
use App\Models\Contract;
use App\Models\Customer;
use App\Services\ContractService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ContractController extends Controller
{
    public function __construct(private readonly ContractService $contractService) {}

    public function index(): Response
    {
        $this->authorize('viewAny', Contract::class);

        $contracts = Contract::with('customer')
            ->latest()
            ->paginate(20);

        return Inertia::render('Contracts/Index', ['contracts' => $contracts]);
    }

    public function create(Customer $customer): Response
    {
        $this->authorize('create', Contract::class);
        return Inertia::render('Contracts/Create', ['customer' => $customer]);
    }

    public function store(StoreContractRequest $request, Customer $customer): RedirectResponse
    {
        $contract = $this->contractService->create($customer, $request->validated());
        return redirect()->route('customers.show', $customer)->with('success', 'Contract created.');
    }

    public function show(Contract $contract): Response
    {
        $this->authorize('view', $contract);
        $contract->load(['customer', 'subscriptions.priceItem']);
        return Inertia::render('Contracts/Show', ['contract' => $contract]);
    }

    public function activate(Contract $contract): RedirectResponse
    {
        $this->authorize('update', $contract);
        $this->contractService->activate($contract);
        return back()->with('success', 'Contract activated.');
    }
}
