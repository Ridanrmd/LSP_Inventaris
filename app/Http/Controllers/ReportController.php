<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Item;
use App\Models\Loan;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $totalItems = Item::count();
        $availableItems = Item::where('status', 'tersedia')->count();
        $borrowedItems = Item::where('status', 'dipinjam')->count();
        $damagedItems = Item::where('status', 'rusak')->count();

        $loanStats = Loan::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $latestLogs = ActivityLog::with('user')->latest()->limit(10)->get();

        $popularItems = Item::withCount('loans')
            ->orderBy('loans_count', 'desc')
            ->limit(5)
            ->get();

        return view('reports.index', compact(
            'totalItems',
            'availableItems',
            'borrowedItems',
            'damagedItems',
            'loanStats',
            'latestLogs',
            'popularItems'
        ));
    }
}
