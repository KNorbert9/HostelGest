<?php

namespace App\Console\Commands;

use App\Models\StockItem;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendLowStockAlerts extends Command
{
    protected $signature   = 'hotel:stock-alerts';
    protected $description = 'Send alerts for low stock items';

    public function handle(): int
    {
        $lowStockItems = StockItem::whereColumn('current_stock', '<=', 'minimum_stock')
            ->where('is_active', true)
            ->with('category')
            ->get();

        if ($lowStockItems->isEmpty()) {
            $this->info('No low stock items found.');
            return self::SUCCESS;
        }

        // Log the alert
        $itemNames = $lowStockItems->pluck('name')->join(', ');
        Log::warning("Low stock alert: {$lowStockItems->count()} items need restocking: {$itemNames}");

        $this->table(
            ['Article', 'Catégorie', 'Stock actuel', 'Stock minimum'],
            $lowStockItems->map(fn($i) => [$i->name, $i->category->name, $i->current_stock.' '.$i->unit, $i->minimum_stock.' '.$i->unit])
        );

        $this->warn("⚠ {$lowStockItems->count()} article(s) en stock bas !");

        // In production, send email/SMS notifications here
        // Mail::to(config('hotel.admin_email'))->send(new LowStockAlert($lowStockItems));

        return self::SUCCESS;
    }
}
