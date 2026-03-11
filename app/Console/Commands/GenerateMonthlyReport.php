<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Models\Reservation;
use App\Models\StockMovement;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class GenerateMonthlyReport extends Command
{
    protected $signature   = 'hotel:monthly-report {--month= : Month in Y-m format}';
    protected $description = 'Generate monthly hotel activity report';

    public function handle(): int
    {
        $month     = $this->option('month') ? now()->parse($this->option('month').'-01') : now()->subMonth();
        $startDate = $month->copy()->startOfMonth();
        $endDate   = $month->copy()->endOfMonth();

        $this->info("Generating report for: {$month->locale('fr')->isoFormat('MMMM YYYY')}");

        // Reservations
        $totalReservations = Reservation::whereBetween('check_in_date', [$startDate, $endDate])->count();
        $checkIns          = Reservation::where('status', 'checked_in')->orWhere('status', 'checked_out')
            ->whereBetween('actual_check_in', [$startDate, $endDate])->count();

        // Revenue
        $totalRevenue = Invoice::where('status', 'paid')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('total_amount');

        // Stock
        $stockOut = StockMovement::where('type', 'out')
            ->whereBetween('movement_date', [$startDate, $endDate])
            ->sum('quantity');

        $report = [
            'month'              => $month->locale('fr')->isoFormat('MMMM YYYY'),
            'total_reservations' => $totalReservations,
            'check_ins'          => $checkIns,
            'total_revenue'      => number_format($totalRevenue, 0, ',', ' ') . ' FCFA',
            'stock_consumed'     => $stockOut,
        ];

        $this->table(['Indicateur', 'Valeur'], collect($report)->map(fn($v, $k) => [$k, $v])->values());

        Log::info('Monthly report generated', $report);

        $this->info('Rapport mensuel généré avec succès !');

        return self::SUCCESS;
    }
}
