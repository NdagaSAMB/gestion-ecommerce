<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * Affiche le tableau de bord.
     */
    public function index()
    {
        $user = Auth::user();
        
        $stats = $this->dashboardService->getDashboardStats();
        $quickActions = $this->dashboardService->getQuickActions();
        $performance = $this->dashboardService->getPerformanceMetrics();
        $topProducts = $this->dashboardService->getTopSellingProducts(5);

        return view('dashboard', [
            'user' => $user,
            'loginDate' => now()->format('d/m/Y H:i'),
            'stats' => $stats,
            'quickActions' => $quickActions,
            'performance' => $performance,
            'topProducts' => $topProducts
        ]);
    }
}
