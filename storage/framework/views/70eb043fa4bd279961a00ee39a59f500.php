<div>
    
    <div class="stats-grid mb-6">
        <div class="stat-card">
            <div class="stat-icon bg-hotel-600">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Arrivées aujourd'hui</p>
                <p class="text-2xl font-bold text-gray-900"><?php echo e($stats['today_checkins'] ?? 0); ?></p>
                <p class="text-xs text-gray-400">Départs: <?php echo e($stats['today_checkouts'] ?? 0); ?></p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-red-500">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Taux d'occupation</p>
                <p class="text-2xl font-bold text-gray-900"><?php echo e($stats['occupancy_rate'] ?? 0); ?>%</p>
                <p class="text-xs text-gray-400"><?php echo e($stats['occupied_rooms'] ?? 0); ?>/<?php echo e($stats['total_rooms'] ?? 0); ?> chambres</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-green-600">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Revenus du mois</p>
                <p class="text-2xl font-bold text-gray-900"><?php echo e(number_format($stats['month_revenue'] ?? 0, 0, ',', ' ')); ?></p>
                <p class="text-xs text-gray-400">FCFA — Aujourd'hui: <?php echo e(number_format($stats['today_revenue'] ?? 0, 0, ',', ' ')); ?></p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-yellow-500">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Réservations en attente</p>
                <p class="text-2xl font-bold text-gray-900"><?php echo e($stats['pending_reservations'] ?? 0); ?></p>
                <p class="text-xs text-gray-400">Stock bas: <?php echo e($stats['low_stock_count'] ?? 0); ?> articles</p>
            </div>
        </div>
    </div>

    
    <div class="charts-grid mb-6">
        <div class="card chart-main" wire:ignore>
            <div class="card-header">
                <h3 class="card-title">Revenus — 30 derniers jours</h3>
                <button wire:click="refresh" class="btn-secondary btn-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    Actualiser
                </button>
            </div>
            <div id="revenue-chart"></div>
        </div>
        <div class="card" wire:ignore>
            <div class="card-header">
                <h3 class="card-title">Occupation des chambres</h3>
            </div>
            <div id="occupancy-donut"></div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Arrivées du jour</h3>
                <a href="<?php echo e(route('reservations.index')); ?>" class="text-xs text-hotel-600 hover:underline">Voir tout</a>
            </div>
            <?php
                $arrivals = \App\Models\Reservation::whereDate('check_in_date', today())
                    ->whereIn('status',['confirmed','checked_in'])
                    ->with(['client','room.type'])->latest()->take(5)->get();
            ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $arrivals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $res): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl mb-2">
                <div class="w-9 h-9 bg-hotel-100 rounded-lg flex items-center justify-center text-hotel-700 font-bold text-sm flex-shrink-0"><?php echo e($res->client->initials); ?></div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-800 truncate"><?php echo e($res->client->full_name); ?></p>
                    <p class="text-xs text-gray-500">Ch. <?php echo e($res->room->number); ?> · <?php echo e($res->total_nights); ?> nuit(s)</p>
                </div>
                <span class="badge <?php echo e($res->status === 'checked_in' ? 'badge-green' : 'badge-blue'); ?>">
                    <?php echo e($res->status === 'checked_in' ? 'Arrivé' : 'Confirmé'); ?>

                </span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty-state py-8"><p class="empty-title">Aucune arrivée aujourd'hui</p></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Alertes stock bas</h3>
                <a href="<?php echo e(route('stock.alerts')); ?>" class="text-xs text-hotel-600 hover:underline">Voir tout</a>
            </div>
            <?php
                $lowStocks = \App\Models\StockItem::whereColumn('current_stock','<=','minimum_stock')
                    ->where('is_active',true)->with('category')->take(5)->get();
            ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $lowStocks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex items-center gap-3 p-3 bg-red-50 rounded-xl border border-red-100 mb-2">
                <div class="w-9 h-9 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-800 truncate"><?php echo e($item->name); ?></p>
                    <p class="text-xs text-red-600"><?php echo e($item->current_stock); ?> <?php echo e($item->unit); ?> (min: <?php echo e($item->minimum_stock); ?>)</p>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty-state py-8"><p class="empty-title text-green-600">Stocks suffisants</p></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('livewire:initialized', () => {
    const chartData = <?php echo json_encode($revenueChart, 15, 512) ?>;
    const stats     = <?php echo json_encode($stats, 15, 512) ?>;

    const revenueChart = new ApexCharts(document.querySelector('#revenue-chart'), {
        chart:    { type: 'area', height: 260, toolbar: { show: false }, zoom: { enabled: false } },
        series:   [{ name: 'Revenus (FCFA)', data: chartData.data }],
        xaxis:    { categories: chartData.labels, labels: { style: { fontSize: '10px', colors: '#9CA3AF' } }, axisBorder: { show: false } },
        yaxis:    { labels: { formatter: v => new Intl.NumberFormat('fr-FR').format(v), style: { fontSize: '10px', colors: '#9CA3AF' } } },
        colors:   ['#1E3A5F'],
        fill:     { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.35, opacityTo: 0.02 } },
        stroke:   { curve: 'smooth', width: 2.5 },
        grid:     { borderColor: '#F1F5F9', strokeDashArray: 4 },
        tooltip:  { y: { formatter: v => new Intl.NumberFormat('fr-FR').format(v) + ' FCFA' } },
        dataLabels: { enabled: false },
    });
    revenueChart.render();

    new ApexCharts(document.querySelector('#occupancy-donut'), {
        chart:   { type: 'donut', height: 260 },
        series:  [stats.occupied_rooms ?? 0, (stats.total_rooms ?? 0) - (stats.occupied_rooms ?? 0)],
        labels:  ['Occupées', 'Disponibles'],
        colors:  ['#DC2626', '#16A34A'],
        legend:  { position: 'bottom' },
        plotOptions: { pie: { donut: { size: '65%', labels: { show: true, total: { show: true, label: 'Occupation', formatter: () => (stats.occupancy_rate ?? 0) + '%', style: { fontSize: '16px', fontWeight: 700, color: '#1E3A5F' } } } } } },
        dataLabels: { enabled: false },
    }).render();

    Livewire.on('dashboardRefreshed', ({ revenueChart: newData }) => {
        if (newData) {
            revenueChart.updateSeries([{ data: newData.data }]);
            revenueChart.updateOptions({ xaxis: { categories: newData.labels } });
        }
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH D:\Projets\Norbert\Laravel\resources\views/livewire/dashboard/dashboard-stats.blade.php ENDPATH**/ ?>