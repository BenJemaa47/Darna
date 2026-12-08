<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Property;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function redirect(Request $request): RedirectResponse
    {
        return redirect()->route($request->user()->role.'.dashboard');
    }

    public function admin(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $statistics = [
            'total_users' => User::count(),
            'owners' => User::where('role', 'owner')->count(),
            'clients' => User::where('role', 'client')->count(),
            'admins' => User::where('role', 'admin')->count(),
            'total_properties' => Property::count(),
            'available_properties' => Property::where('status', 'available')->count(),
            'rented_properties' => Property::where('status', 'rented')->count(),
            'sold_properties' => Property::where('status', 'sold')->count(),
            'pending_visits' => Visit::where('status', 'pending')->count(),
            'accepted_visits' => Visit::where('status', 'accepted')->count(),
            'completed_visits' => Visit::where('status', 'completed')->count(),
            'active_contracts' => Contract::where('status', 'active')->count(),
            'completed_contracts' => Contract::where('status', 'completed')->count(),
        ];

        $propertiesByTransaction = Property::select('transaction_type', DB::raw('count(*) as total'))
            ->groupBy('transaction_type')->pluck('total', 'transaction_type');
        $propertiesByType = Property::select('type', DB::raw('count(*) as total'))
            ->groupBy('type')->pluck('total', 'type');
        $propertiesByStatus = Property::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status');
        $contractsByType = Contract::select('contract_type', DB::raw('count(*) as total'))
            ->groupBy('contract_type')->pluck('total', 'contract_type');

        $visitsOverTime = Visit::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as total'))
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')->orderBy('date')->get();

        $monthlyProperties = Property::select(
            DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
            DB::raw('count(*) as total')
        )->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('month')->orderBy('month')->get();

        $recentProperties = Property::with('owner:id,name')->latest()->take(5)->get();
        $recentVisits = Visit::with(['property:id,title', 'client:id,name'])->latest()->take(5)->get();
        $recentContracts = Contract::with(['property:id,title', 'client:id,name'])->latest()->take(5)->get();

        return view('dashboards.admin', compact(
            'statistics',
            'propertiesByTransaction',
            'propertiesByType',
            'propertiesByStatus',
            'contractsByType',
            'visitsOverTime',
            'monthlyProperties',
            'recentProperties',
            'recentVisits',
            'recentContracts',
        ));
    }

    public function owner(Request $request): View
    {
        $properties = $request->user()->properties()->latest()->get();

        return view('dashboards.owner', ['properties' => $properties]);
    }

    public function client(Request $request): View
    {
        $visits = $request->user()->visits()->with('property')->latest()->get();
        $contracts = $request->user()->contracts()->with('property')->latest()->take(5)->get();

        return view('dashboards.client', compact('visits', 'contracts'));
    }
}
