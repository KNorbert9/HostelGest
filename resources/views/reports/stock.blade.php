<x-app-layout>
    <x-slot name="title">Rapport de stock</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Rapport de stock</h1>
        </div>
        <div class="flex gap-3">
            <a href="{{ request()->fullUrlWithQuery(['export'=>'excel']) }}" class="btn-secondary">Export Excel</a>
            <a href="{{ route('reports.index') }}" class="btn-ghost">Retour</a>
        </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
        <div class="card p-4 text-center">
            <p class="text-3xl font-bold text-hotel-700">{{ $stats['total_articles'] }}</p>
            <p class="text-xs text-gray-500">Articles actifs</p>
        </div>
        <div class="card p-4 text-center">
            <p class="text-2xl font-bold text-gray-700">{{ number_format($stats['total_value'], 0, ',', ' ') }}</p>
            <p class="text-xs text-gray-500">Valeur stock (FCFA)</p>
        </div>
        <div class="card p-4 text-center">
            <p class="text-3xl font-bold text-red-600">{{ $stats['low_stock'] }}</p>
            <p class="text-xs text-gray-500">Stock bas / rupture</p>
        </div>
        <div class="card p-4 text-center">
            <p class="text-3xl font-bold text-blue-600">{{ $stats['movements_month'] }}</p>
            <p class="text-xs text-gray-500">Mouvements ce mois</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="card">
            <h3 class="card-title mb-4">Valeur par catégorie</h3>
            @foreach($byCategory as $cat)
            <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-hotel-100 rounded-lg flex items-center justify-center text-hotel-700 text-xs font-bold">
                        {{ substr($cat['name'], 0, 2) }}
                    </div>
                    <div>
                        <p class="text-sm font-medium">{{ $cat['name'] }}</p>
                        <p class="text-xs text-gray-500">{{ $cat['count'] }} articles</p>
                    </div>
                </div>
                <p class="font-semibold text-sm">{{ number_format($cat['value'], 0, ',', ' ') }} FCFA</p>
            </div>
            @endforeach
        </div>
        <div class="card">
            <h3 class="card-title mb-4">Articles les plus consommés</h3>
            @foreach($topConsumed as $item)
            <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                <div>
                    <p class="text-sm font-medium">{{ $item['name'] }}</p>
                    <p class="text-xs text-gray-500">{{ $item['category'] }}</p>
                </div>
                <div class="text-right">
                    <p class="font-semibold text-sm text-red-700">-{{ $item['consumed'] }} {{ $item['unit'] }}</p>
                    <p class="text-xs text-gray-400">ce mois</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
