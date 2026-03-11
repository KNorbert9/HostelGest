<?php
namespace App\Services;
use App\Models\{Reservation, Invoice, Payment, Room, StockItem, Order, Client, Employee};
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ReportService
{
    public function getDashboardStats(): array
    {
        $today       = today();
        $thisMonth   = Carbon::now()->startOfMonth();
        $lastMonth   = Carbon::now()->subMonth()->startOfMonth();
        $rooms       = Room::where('is_active', true)->get();
        $totalRooms  = $rooms->count();
        $occupiedRooms = $rooms->where('status','occupied')->count();

        return [
            'today_checkins'   => Reservation::whereDate('check_in_date', $today)->whereIn('status',['confirmed','checked_in'])->count(),
            'today_checkouts'  => Reservation::whereDate('check_out_date', $today)->where('status','checked_in')->count(),
            'occupied_rooms'   => $occupiedRooms,
            'total_rooms'      => $totalRooms,
            'occupancy_rate'   => $totalRooms > 0 ? round(($occupiedRooms/$totalRooms)*100,1) : 0,
            'pending_reservations' => Reservation::where('status','pending')->count(),
            'today_revenue'    => Payment::whereDate('paid_at', $today)->sum('amount'),
            'month_revenue'    => Payment::where('paid_at','>=',$thisMonth)->sum('amount'),
            'last_month_revenue'=> Payment::whereBetween('paid_at',[$lastMonth,$thisMonth])->sum('amount'),
            'low_stock_count'  => StockItem::whereColumn('current_stock','<=','minimum_stock')->where('is_active',true)->count(),
            'pending_leaves'   => \App\Models\LeaveRequest::where('status','pending')->count(),
            'total_clients'    => Client::count(),
            'new_clients_month'=> Client::where('created_at','>=',$thisMonth)->count(),
        ];
    }

    public function getRevenueChart(int $days = 30): array
    {
        $data = [];
        $labels = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labels[] = $date->format('d/m');
            $data[]   = (float) Payment::whereDate('paid_at', $date)->sum('amount');
        }
        return ['labels' => $labels, 'data' => $data];
    }

    public function getMonthlyRevenue(int $months = 12): array
    {
        $data = [];
        $labels = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i)->startOfMonth();
            $labels[] = $date->locale('fr')->isoFormat('MMM YYYY');
            $data[]   = (float) Payment::whereBetween('paid_at', [$date, $date->copy()->endOfMonth()])->sum('amount');
        }
        return ['labels' => $labels, 'data' => $data];
    }

    public function getOccupancyByType(): array
    {
        $types = \App\Models\RoomType::withCount(['rooms as total_rooms','rooms as occupied_rooms'=>fn($q)=>$q->where('status','occupied')])->get();
        return [
            'labels' => $types->pluck('name')->toArray(),
            'data'   => $types->map(fn($t)=>$t->total_rooms > 0 ? round(($t->occupied_rooms/$t->total_rooms)*100,1) : 0)->toArray(),
        ];
    }
}
