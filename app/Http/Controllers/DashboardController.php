<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Customer;
use Carbon\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $today = Carbon::today();

        return Inertia::render('Dashboard', [
            'stats' => [
                'total_customers'   => Customer::count(),
                'active_customers'  => Customer::where('status', 'active')->count(),
                'draft_customers'   => Customer::where('status', 'draft')->count(),
                'expiring_30_days'  => Contract::where('status', 'active')
                    ->whereBetween('end_date', [$today, $today->copy()->addDays(30)])
                    ->count(),
                'expired_contracts' => Contract::where('status', 'active')
                    ->where('end_date', '<', $today)
                    ->count(),
            ],
        ]);
    }
}
