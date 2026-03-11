<?php
namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use App\Services\ReservationService;
use App\Services\InvoiceService;
use App\Services\RoomAvailabilityService;
use App\Services\ReportService;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {
        $this->app->singleton(ReservationService::class);
        $this->app->singleton(InvoiceService::class);
        $this->app->singleton(RoomAvailabilityService::class);
        $this->app->singleton(ReportService::class);
    }

    public function boot(): void {
        // Set locale for Carbon
        \Carbon\Carbon::setLocale('fr');
    }
}
