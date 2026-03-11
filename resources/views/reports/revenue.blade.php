<x-app-layout>
    <x-slot name="title">Rapport de revenus</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Rapport de revenus</h1>
        </div>
        <div class="flex gap-3">
            <a href="{{ request()->fullUrlWithQuery(['export'=>'excel']) }}" class="btn-secondary">Export Excel</a>
            <a href="{{ route('reports.index') }}" class="btn-ghost">Retour</a>
        </div>
    </div>

    <div class="card mb-6">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <input type="date" name="from" value="{{ request('from', now()->startOfMonth()->format('Y-m-d')) }}" class="form-input py-2 w-auto">
            <span class="text-gray-400">→</span>
            <input type="date" name="to" value="{{ request('to', now()->format('Y-m-d')) }}" class="form-input py-2 w-auto">
            <button type="submit" class="btn-primary">Filtrer</button>
        </form>
    </div>

    <div class="stats-grid mb-6">
        <div class="stat-card">
            <div class="stat-icon bg-hotel-600">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total revenus</p>
                <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['total'], 0, ',', ' ') }}</p>
                <p class="text-xs text-gray-400">FCFA</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-green-500">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Chambres</p>
                <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['rooms'], 0, ',', ' ') }}</p>
                <p class="text-xs text-gray-400">FCFA · {{ $stats['rooms_pct'] }}%</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-orange-500">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Restaurant</p>
                <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['restaurant'], 0, ',', ' ') }}</p>
                <p class="text-xs text-gray-400">FCFA · {{ $stats['restaurant_pct'] }}%</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-blue-500">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Factures émises</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['invoices_count'] }}</p>
                <p class="text-xs text-gray-400">Moy: {{ number_format($stats['avg_invoice'], 0, ',', ' ') }} FCFA</p>
            </div>
        </div>
    </div>

    <div class="card" wire:ignore>
        <h3 class="card-title mb-2">Évolution des revenus</h3>
        <div id="revenue-detail-chart"></div>
    </div>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const data = @json($chartData);
        new ApexCharts(document.querySelector('#revenue-detail-chart'), {
            chart: { type: 'area', height: 300, toolbar: { show: false } },
            series: [
                { name: 'Chambres', data: data.rooms },
                { name: 'Restaurant', data: data.restaurant },
            ],
            xaxis: { categories: data.labels, labels: { style: { fontSize: '10px', colors: '#9CA3AF' } } },
            yaxis: { labels: { formatter: v => new Intl.NumberFormat('fr-FR').format(v), style: { fontSize: '10px', colors: '#9CA3AF' } } },
            colors: ['#1E3A5F', '#B8860B'],
            fill: { type: 'gradient', gradient: { opacityFrom: 0.3, opacityTo: 0.02 } },
            stroke: { curve: 'smooth', width: 2.5 },
            dataLabels: { enabled: false },
            legend: { position: 'top' },
            tooltip: { y: { formatter: v => new Intl.NumberFormat('fr-FR').format(v) + ' FCFA' } }
        }).render();
    });
    </script>
    @endpush
</x-app-layout>
