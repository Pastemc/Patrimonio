<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Category;
use App\Models\Location;
use App\Models\AssetMovement;
use App\Models\MaintenanceRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAssets = Asset::count();
        $totalValue = Asset::sum('current_value');
        $totalCategories = Category::where('is_active', true)->count();
        $totalLocations = Location::where('is_active', true)->count();
        
        $assetsByStatus = Asset::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get();
        
        $assetsByCondition = Asset::select('condition', DB::raw('count(*) as total'))
            ->groupBy('condition')
            ->get();
        
        $assetsByCategory = Asset::select('categories.name', DB::raw('count(*) as total'))
            ->join('categories', 'assets.category_id', '=', 'categories.id')
            ->groupBy('categories.name')
            ->limit(10)
            ->get();
        
        $recentMovements = AssetMovement::with(['asset', 'fromLocation', 'toLocation', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        $upcomingMaintenance = MaintenanceRecord::with(['asset', 'user'])
            ->where('status', '!=', 'Completado')
            ->where('maintenance_date', '>=', now())
            ->orderBy('maintenance_date', 'asc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalAssets',
            'totalValue',
            'totalCategories',
            'totalLocations',
            'assetsByStatus',
            'assetsByCondition',
            'assetsByCategory',
            'recentMovements',
            'upcomingMaintenance'
        ));
    }
}