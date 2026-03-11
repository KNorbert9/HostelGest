<x-app-layout>
    <x-slot name="title">Alertes stock</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Alertes stock</h1>
            <p class="page-subtitle">Articles à réapprovisionner</p>
        </div>
        <a href="{{ route('stock.index') }}" class="btn-secondary">Retour au stock</a>
    </div>

    @if($outOfStock->count())
    <div class="mb-6">
        <h2 class="text-base font-bold text-red-700 mb-3 flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-red-600 animate-pulse"></span>
            Rupture de stock ({{ $outOfStock->count() }})
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">
            @foreach($outOfStock as $item)
            <div class="card border-l-4 border-l-red-500">
                <div class="flex items-start justify-between mb-2">
                    <div>
                        <p class="font-semibold text-gray-800">{{ $item->name }}</p>
                        <p class="text-xs text-gray-500">{{ $item->category->name }}</p>
                    </div>
                    <span class="badge badge-red">Rupture</span>
                </div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xl font-bold text-red-600">0 {{ $item->unit }}</p>
                        <p class="text-xs text-gray-500">Min: {{ $item->minimum_stock }}</p>
                    </div>
                    <a href="{{ route('stock.show', $item) }}" class="btn-danger btn-sm">Commander</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($lowStock->count())
    <div>
        <h2 class="text-base font-bold text-yellow-700 mb-3 flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-yellow-500"></span>
            Stock bas ({{ $lowStock->count() }})
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">
            @foreach($lowStock as $item)
            <div class="card border-l-4 border-l-yellow-400">
                <div class="flex items-start justify-between mb-2">
                    <div>
                        <p class="font-semibold text-gray-800">{{ $item->name }}</p>
                        <p class="text-xs text-gray-500">{{ $item->category->name }}</p>
                    </div>
                    <span class="badge badge-yellow">Stock bas</span>
                </div>
                <div class="stock-bar-wrapper mb-2">
                    <div class="stock-bar bg-yellow-500" style="width: {{ min($item->stock_percent, 100) }}%"></div>
                </div>
                <div class="flex items-center justify-between">
                    <p class="text-sm">{{ $item->current_stock }}/{{ $item->minimum_stock }} {{ $item->unit }}</p>
                    <a href="{{ route('stock.show', $item) }}" class="btn-warning btn-sm">Voir</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($outOfStock->count() === 0 && $lowStock->count() === 0)
    <div class="empty-state py-20">
        <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <p class="empty-title text-green-700">Tous les stocks sont suffisants</p>
        <p class="empty-subtitle">Aucune alerte en ce moment</p>
    </div>
    @endif
</x-app-layout>
