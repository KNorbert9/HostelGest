<?php
namespace App\Http\Controllers\Dashboard;
use App\Http\Controllers\Controller;
use App\Services\ReportService;

class DashboardController extends Controller
{
    public function index(ReportService $reportService)
    {
        return view('dashboard', [
            'stats'        => $reportService->getDashboardStats(),
            'revenueChart' => $reportService->getRevenueChart(30),
            'occupancy'    => $reportService->getOccupancyByType(),
        ]);
    }
}
