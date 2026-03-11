<x-app-layout>
    <x-slot name="title">Rapport d'occupation</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Rapport d'occupation</h1>
            <p class="page-subtitle">{{ now()->locale('fr')->isoFormat('MMMM YYYY') }}</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ request()->fullUrlWithQuery(['export'=>'pdf']) }}" class="btn-secondary" target="_blank">PDF</a>
            <a href="{{ request()->fullUrlWithQuery(['export'=>'excel']) }}" class="btn-secondary">Excel</a>
            <a href="{{ route('reports.index') }}" class="btn-ghost">Retour</a>
        </div>
    </div>

    {{-- Period filter --}}
    <div class="card mb-6">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <input type="month" name="month" value="{{ request('month', now()->format('Y-m')) }}" class="form-input py-2 w-auto">
            <button type="submit" class="btn-primary">Filtrer</button>
        </form>
    </div>

    {{-- Summary --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
        <div class="card p-4 text-center">
            <p class="text-3xl font-bold text-hotel-700">{{ $stats['avg_occupancy'] }}%</p>
            <p class="text-xs text-gray-500">Taux moyen</p>
        </div>
        <div class="card p-4 text-center">
            <p class="text-3xl font-bold text-green-600">{{ $stats['max_occupancy'] }}%</p>
            <p class="text-xs text-gray-500">Pic d'occupation</p>
        </div>
        <div class="card p-4 text-center">
            <p class="text-3xl font-bold text-gray-700">{{ $stats['total_nights'] }}</p>
            <p class="text-xs text-gray-500">Nuits vendues</p>
        </div>
        <div class="card p-4 text-center">
            <p class="text-2xl font-bold text-gray-700">{{ number_format($stats['revpar'], 0, ',', ' ') }}</p>
            <p class="text-xs text-gray-500">RevPAR (FCFA)</p>
        </div>
    </div>

    {{-- Occupation by type --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="card">
            <h3 class="card-title mb-4">Par type de chambre</h3>
            @foreach($byType as $type)
            <div class="mb-3">
                <div class="flex justify-between text-sm mb-1">
                    <span class="font-medium">{{ $type['name'] }}</span>
                    <span class="text-gray-500">{{ $type['rate'] }}% · {{ $type['nights'] }} nuits</span>
                </div>
                <div class="stock-bar-wrapper">
                    <div class="stock-bar bg-hotel-600" style="width: {{ $type['rate'] }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="card" wire:ignore>
            <h3 class="card-title mb-2">Évolution journalière</h3>
            <div id="daily-occupancy-chart"></div>
        </div>
    </div>

    {{-- Room by room --}}
    <div class="card">
        <h3 class="card-title mb-4">Par chambre</h3>
        <div class="table-wrapper">
            <table class="data-table">
                <thead><tr><th>Chambre</th><th>Type</th><th>Nuits disponibles</th><th>Nuits vendues</th><th>Taux</th><th>Revenu</th></tr></thead>
                <tbody>
                @foreach($byRoom as $room)
                <tr>
                    <td class="font-bold text-hotel-700">{{ $room['number'] }}</td>
                    <td class="text-sm">{{ $room['type'] }}</td>
                    <td class="text-center">{{ $room['available_nights'] }}</td>
                    <td class="text-center font-semibold">{{ $room['sold_nights'] }}</td>
                    <td>
                        <div class="flex items-center gap-2">
                            <div class="flex-1 bg-gray-100 rounded-full h-2 max-w-20">
                                <div class="h-2 rounded-full {{ $room['rate'] >= 70 ? 'bg-green-500' : ($room['rate'] >= 40 ? 'bg-yellow-500' : 'bg-red-500') }}"
                                     style="width: {{ $room['rate'] }}%"></div>
                            </div>
                            <span class="text-sm font-medium">{{ $room['rate'] }}%</span>
                        </div>
                    </td>
                    <td class="font-semibold text-sm">{{ number_format($room['revenue'], 0, ',', ' ') }} FCFA</td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const daily = @json($dailyOccupancy);
        new ApexCharts(document.querySelector('#daily-occupancy-chart'), {
            chart: { type: 'area', height: 220, toolbar: { show: false } },
            series: [{ name: 'Occupation', data: daily.data }],
            xaxis: { categories: daily.labels, labels: { style: { fontSize: '9px', colors: '#9CA3AF' } } },
            yaxis: { labels: { formatter: v => v + '%', style: { fontSize: '10px' } }, max: 100 },
            colors: ['#1E3A5F'],
            fill: { type: 'gradient', gradient: { opacityFrom: 0.35, opacityTo: 0.02 } },
            stroke: { curve: 'smooth', width: 2 },
            dataLabels: { enabled: false },
        }).render();
    });
    </script>
    @endpush
</x-app-layout>
