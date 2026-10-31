<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard with summary metrics.
     */
    public function index(): View
    {
        $totalItems = Item::count();
        $activeItems = Item::where('status', 'active')->count();
        $inactiveItems = Item::where('status', 'inactive')->count();
        $recentItems = Item::with('creator')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalItems',
            'activeItems',
            'inactiveItems',
            'recentItems'
        ));
    }
}
