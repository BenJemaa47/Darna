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

        $userCounts = User::select('role', DB::raw('count(*) as total'))
            ->groupBy('role')->pluck('total', 'role');
        $propertyCounts = Property::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status');
        $visitCounts = Visit::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status');
        $contractCounts = Contract::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status');

        $statistics = [
            'total_users' => $userCounts->sum(),
            'owners' => $userCounts->get('owner', 0),
            'clients' => $userCounts->get('client', 0),
            'admins' => $userCounts->get('admin', 0),
            'total_properties' => $propertyCounts->sum(),
            'available_properties' => $propertyCounts->get('available', 0),
            'rented_properties' => $propertyCounts->get('rented', 0),
            'sold_properties' => $propertyCounts->get('sold', 0),
            'pending_visits' => $visitCounts->get('pending', 0),
            'accepted_visits' => $visitCounts->get('accepted', 0),
            'completed_visits' => $visitCounts->get('completed', 0),
            'active_contracts' => $contractCounts->get('approved', 0) + $contractCounts->get('signed', 0),
            'completed_contracts' => $contractCounts->get('signed', 0),
            'pending_contracts' => $contractCounts->get('pending', 0),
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
