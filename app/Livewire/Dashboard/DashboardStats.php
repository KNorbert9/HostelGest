<?php
namespace App\Livewire\Dashboard;
use Livewire\Component;
use App\Services\ReportService;

class DashboardStats extends Component
{
    public array $stats = [];
    public array $revenueChart = [];
    public array $occupancy = [];

    public function mount(ReportService $service): void
    {
        $this->loadData($service);
    }

    public function refresh(ReportService $service): void
    {
        $this->loadData($service);
        $this->dispatch('dashboardRefreshed', revenueChart: $this->revenueChart);
    }

    private function loadData(ReportService $service): void
    {
        $this->stats        = $service->getDashboardStats();
        $this->revenueChart = $service->getRevenueChart(30);
        $this->occupancy    = $service->getOccupancyByType();
    }

    public function render()
    {
        return view('livewire.dashboard.dashboard-stats');
    }
}
