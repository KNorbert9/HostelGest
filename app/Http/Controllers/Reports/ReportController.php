<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\StockItem;
use App\Models\StockMovement;
use App\Models\Client;
use App\Services\ReportService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(private ReportService $service) {}

    public function index()
    {
        $now = now();
        $monthlyRevenue  = $this->service->getMonthlyRevenue(12);
        $occupancyByType = $this->service->getOccupancyByType();

        $total = Room::count();
        $occupied = Room::where('status', 'occupied')->count();

        $stats = [
            'month_revenue'      => Invoice::where('status', 'paid')->whereMonth('created_at', $now->month)->whereYear('created_at', $now->year)->sum('total_amount'),
            'avg_occupancy'      => $total > 0 ? round($occupied / $total * 100) : 0,
            'month_reservations' => Reservation::whereMonth('created_at', $now->month)->whereYear('created_at', $now->year)->count(),
            'month_checkins'     => Reservation::whereMonth('actual_check_in', $now->month)->whereYear('actual_check_in', $now->year)->whereNotNull('actual_check_in')->count(),
            'month_clients'      => Client::whereMonth('created_at', $now->month)->whereYear('created_at', $now->year)->count(),
            'new_clients'        => Client::whereMonth('created_at', $now->month)->whereYear('created_at', $now->year)->count(),
        ];

        return view('reports.index', compact('stats', 'monthlyRevenue', 'occupancyByType'));
    }

    public function occupancy(Request $request)
    {
        $month     = $request->input('month') ? Carbon::parse($request->input('month').'-01') : now();
        $startDate = $month->copy()->startOfMonth();
        $endDate   = $month->copy()->endOfMonth();
        $daysInMonth = $endDate->day;
        $totalRooms  = Room::count();

        $soldNights  = Reservation::whereBetween('check_in_date', [$startDate, $endDate])->whereIn('status', ['checked_in','checked_out'])->sum('total_nights');
        $availNights = $totalRooms * $daysInMonth;
        $avgOccupancy = $availNights > 0 ? round($soldNights / $availNights * 100) : 0;

        $byType = RoomType::withCount('rooms')->get()->map(function ($type) use ($startDate, $endDate) {
            $nights = Reservation::whereHas('room', fn($q) => $q->where('room_type_id', $type->id))
                ->whereBetween('check_in_date', [$startDate, $endDate])
                ->whereIn('status', ['checked_in','checked_out'])
                ->sum('total_nights');
            $available = $type->rooms_count * Carbon::parse($startDate)->daysInMonth;
            return ['name' => $type->name, 'nights' => $nights, 'rate' => $available > 0 ? round($nights / $available * 100) : 0];
        })->toArray();

        $byRoom = Room::with('type')->get()->map(function ($room) use ($startDate, $endDate, $daysInMonth) {
            $nights  = Reservation::where('room_id', $room->id)->whereBetween('check_in_date', [$startDate, $endDate])->whereIn('status',['checked_in','checked_out'])->sum('total_nights');
            $revenue = Reservation::where('room_id', $room->id)->whereBetween('check_in_date', [$startDate, $endDate])->whereIn('status',['checked_in','checked_out'])->sum('total_amount');
            return ['number' => $room->number, 'type' => $room->type->name, 'available_nights' => $daysInMonth, 'sold_nights' => $nights, 'rate' => $daysInMonth > 0 ? round($nights / $daysInMonth * 100) : 0, 'revenue' => $revenue];
        })->toArray();

        $dailyData = []; $dailyLabels = [];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $date = $month->copy()->setDay($d);
            $occ = Reservation::where('check_in_date','<=',$date)->where('check_out_date','>',$date)->whereIn('status',['checked_in','checked_out'])->count();
            $dailyData[]   = $totalRooms > 0 ? round($occ / $totalRooms * 100) : 0;
            $dailyLabels[] = $d;
        }

        $stats = [
            'avg_occupancy' => $avgOccupancy,
            'max_occupancy' => !empty($dailyData) ? max($dailyData) : 0,
            'total_nights'  => $soldNights,
            'revpar'        => $availNights > 0 ? round(Invoice::whereHas('reservation', fn($q) => $q->whereBetween('check_in_date', [$startDate, $endDate]))->where('status','paid')->sum('total_amount') / $availNights) : 0,
        ];
        $dailyOccupancy = ['labels' => $dailyLabels, 'data' => $dailyData];

        return view('reports.occupancy', compact('stats', 'byType', 'byRoom', 'dailyOccupancy'));
    }

    public function revenue(Request $request)
    {
        $from = $request->input('from') ? Carbon::parse($request->input('from')) : now()->startOfMonth();
        $to   = $request->input('to') ? Carbon::parse($request->input('to')) : now();

        $roomRevenue       = Invoice::where('status','paid')->whereBetween('created_at', [$from, $to])->whereHas('reservation')->sum('total_amount');
        $restaurantRevenue = Order::where('status','served')->whereBetween('created_at', [$from, $to])->sum('total_amount');
        $total = $roomRevenue + $restaurantRevenue;

        $days = collect();
        $current = $from->copy();
        while ($current->lte($to)) { $days->push($current->copy()); $current->addDay(); }

        $chartData = [
            'labels'     => $days->map(fn($d) => $d->format('d/m'))->toArray(),
            'rooms'      => $days->map(fn($d) => Invoice::where('status','paid')->whereDate('created_at', $d)->whereHas('reservation')->sum('total_amount'))->toArray(),
            'restaurant' => $days->map(fn($d) => Order::where('status','served')->whereDate('created_at', $d)->sum('total_amount'))->toArray(),
        ];

        $invoicesInPeriod = Invoice::where('status','paid')->whereBetween('created_at', [$from, $to])->get();
        $stats = [
            'total'          => $total,
            'rooms'          => $roomRevenue,
            'restaurant'     => $restaurantRevenue,
            'rooms_pct'      => $total > 0 ? round($roomRevenue / $total * 100) : 0,
            'restaurant_pct' => $total > 0 ? round($restaurantRevenue / $total * 100) : 0,
            'invoices_count' => $invoicesInPeriod->count(),
            'avg_invoice'    => $invoicesInPeriod->count() > 0 ? round($invoicesInPeriod->avg('total_amount')) : 0,
        ];

        return view('reports.revenue', compact('stats', 'chartData'));
    }

    public function stock()
    {
        $now        = now();
        $totalItems = StockItem::where('is_active', true)->count();
        $totalValue = StockItem::where('is_active', true)->selectRaw('SUM(current_stock * unit_price) as value')->value('value') ?? 0;
        $lowStockCount = StockItem::whereColumn('current_stock','<=','minimum_stock')->where('is_active',true)->count();
        $movementsMonth = StockMovement::whereMonth('movement_date', $now->month)->whereYear('movement_date', $now->year)->count();

        $byCategory = \App\Models\StockCategory::with('items')->get()->map(fn($cat) => [
            'name'  => $cat->name,
            'count' => $cat->items->where('is_active', true)->count(),
            'value' => $cat->items->sum(fn($i) => $i->current_stock * $i->unit_price),
        ])->toArray();

        $topConsumed = StockMovement::where('type', 'out')
            ->whereMonth('movement_date', $now->month)->whereYear('movement_date', $now->year)
            ->with('stockItem.category')
            ->selectRaw('stock_item_id, SUM(quantity) as total_consumed')
            ->groupBy('stock_item_id')->orderByDesc('total_consumed')->take(10)->get()
            ->map(fn($m) => ['name' => $m->stockItem->name, 'category' => $m->stockItem->category->name, 'consumed' => $m->total_consumed, 'unit' => $m->stockItem->unit])
            ->toArray();

        $stats = ['total_articles' => $totalItems, 'total_value' => $totalValue, 'low_stock' => $lowStockCount, 'movements_month' => $movementsMonth];

        return view('reports.stock', compact('stats', 'byCategory', 'topConsumed'));
    }
}
