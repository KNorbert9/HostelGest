<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('title', null, []); ?> Rapports <?php $__env->endSlot(); ?>

    <div class="page-header">
        <div>
            <h1 class="page-title">Rapports & Statistiques</h1>
            <p class="page-subtitle">Analyses et exports</p>
        </div>
    </div>

    
    <div class="stats-grid mb-6">
        <div class="stat-card">
            <div class="stat-icon bg-hotel-600">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Revenus du mois</p>
                <p class="text-2xl font-bold text-gray-900"><?php echo e(number_format($stats['month_revenue'], 0, ',', ' ')); ?></p>
                <p class="text-xs text-gray-400">FCFA</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-green-500">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Taux occupation moyen</p>
                <p class="text-2xl font-bold text-gray-900"><?php echo e($stats['avg_occupancy']); ?>%</p>
                <p class="text-xs text-gray-400">Ce mois</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-blue-500">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Réservations ce mois</p>
                <p class="text-2xl font-bold text-gray-900"><?php echo e($stats['month_reservations']); ?></p>
                <p class="text-xs text-gray-400"><?php echo e($stats['month_checkins']); ?> arrivées</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-gold-500 bg-yellow-500">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Clients ce mois</p>
                <p class="text-2xl font-bold text-gray-900"><?php echo e($stats['month_clients']); ?></p>
                <p class="text-xs text-gray-400"><?php echo e($stats['new_clients']); ?> nouveaux</p>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
            ['title'=>"Rapport d'occupation",'desc'=>'Taux d\'occupation par chambre et type','icon'=>'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4','route'=>'reports.occupancy','color'=>'bg-hotel-600'],
            ['title'=>'Rapport de revenus','desc'=>'Revenus journaliers, mensuels, par source','icon'=>'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z','route'=>'reports.revenue','color'=>'bg-green-600'],
            ['title'=>'Rapport de stock','desc'=>'Consommations, mouvements, valorisation','icon'=>'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4','route'=>'reports.stock','color'=>'bg-yellow-600'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route($report['route'])); ?>" class="card hover:shadow-card-hover transition-all group">
            <div class="flex items-center gap-4 mb-3">
                <div class="w-12 h-12 <?php echo e($report['color']); ?> rounded-xl flex items-center justify-center text-white flex-shrink-0 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo e($report['icon']); ?>"/></svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 group-hover:text-hotel-700 transition-colors"><?php echo e($report['title']); ?></h3>
                    <p class="text-xs text-gray-500"><?php echo e($report['desc']); ?></p>
                </div>
            </div>
            <div class="flex items-center justify-between text-sm">
                <span class="text-hotel-600 font-medium group-hover:underline">Voir le rapport</span>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-hotel-600 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <div class="charts-grid mt-6">
        <div class="card chart-main" wire:ignore>
            <div class="card-header mb-2">
                <h3 class="card-title">Revenus — 12 derniers mois</h3>
                <div class="flex gap-2">
                    <a href="<?php echo e(route('reports.revenue')); ?>?export=excel" class="btn-secondary btn-sm">Export Excel</a>
                    <a href="<?php echo e(route('reports.revenue')); ?>?export=pdf" class="btn-secondary btn-sm">Export PDF</a>
                </div>
            </div>
            <div id="revenue-chart-monthly"></div>
        </div>
        <div class="card" wire:ignore>
            <h3 class="card-title mb-2">Occupation par type</h3>
            <div id="type-chart"></div>
        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const monthlyData = <?php echo json_encode($monthlyRevenue, 15, 512) ?>;
        new ApexCharts(document.querySelector('#revenue-chart-monthly'), {
            chart: { type: 'bar', height: 240, toolbar: { show: false } },
            series: [{ name: 'Revenus', data: monthlyData.data }],
            xaxis: { categories: monthlyData.labels, labels: { style: { fontSize: '11px', colors: '#9CA3AF' } } },
            yaxis: { labels: { formatter: v => new Intl.NumberFormat('fr-FR').format(v) + 'k', style: { fontSize: '10px', colors: '#9CA3AF' } } },
            colors: ['#1E3A5F'],
            dataLabels: { enabled: false },
            grid: { borderColor: '#F1F5F9' },
            tooltip: { y: { formatter: v => new Intl.NumberFormat('fr-FR').format(v) + ' FCFA' } }
        }).render();

        const typeData = <?php echo json_encode($occupancyByType, 15, 512) ?>;
        new ApexCharts(document.querySelector('#type-chart'), {
            chart: { type: 'bar', height: 240, toolbar: { show: false } },
            series: [{ name: 'Taux occupation', data: typeData.data }],
            xaxis: { categories: typeData.labels, labels: { style: { fontSize: '10px', colors: '#9CA3AF' } } },
            yaxis: { labels: { formatter: v => v + '%', style: { fontSize: '10px', colors: '#9CA3AF' } }, max: 100 },
            colors: ['#B8860B'],
            dataLabels: { enabled: true, formatter: v => v + '%', style: { fontSize: '10px' } },
            grid: { borderColor: '#F1F5F9' },
        }).render();
    });
    </script>
    <?php $__env->stopPush(); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH D:\Projets\Norbert\Laravel\resources\views/reports/index.blade.php ENDPATH**/ ?>