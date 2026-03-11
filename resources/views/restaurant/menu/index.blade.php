<x-app-layout>
    <x-slot name="title">Carte du menu</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Carte du menu</h1>
            <p class="page-subtitle">Plats, boissons et prix</p>
        </div>
        <a href="{{ route('restaurant.menu.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Ajouter un article
        </a>
    </div>

    @foreach($categories as $category)
    <div class="mb-6">
        <h2 class="text-lg font-bold text-gray-800 mb-3 flex items-center gap-2">
            <span class="w-8 h-8 bg-hotel-600 rounded-lg flex items-center justify-center text-white text-sm font-bold">{{ $loop->iteration }}</span>
            {{ $category->name }}
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">
            @forelse($category->items as $item)
            <div class="card flex items-center justify-between gap-3 {{ !$item->is_available ? 'opacity-60' : '' }}">
                <div class="flex-1">
                    <div class="flex items-start gap-2">
                        <div>
                            <p class="font-semibold text-gray-800">{{ $item->name }}</p>
                            @if($item->description)
                            <p class="text-xs text-gray-500 mt-0.5">{{ $item->description }}</p>
                            @endif
                            <div class="flex items-center gap-2 mt-1">
                                <p class="font-bold text-hotel-700">{{ number_format($item->price, 0, ',', ' ') }} FCFA</p>
                                @if(!$item->is_available)
                                <span class="badge badge-red text-xs">Indisponible</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex gap-1 flex-shrink-0">
                    <a href="{{ route('restaurant.menu.edit', $item) }}" class="btn-icon text-blue-500 hover:bg-blue-50">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </a>
                    <form action="{{ route('restaurant.menu.destroy', $item) }}" method="POST" onsubmit="return confirm('Supprimer cet article ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-icon text-red-500 hover:bg-red-50">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <p class="text-gray-400 text-sm col-span-full py-2">Aucun article dans cette catégorie</p>
            @endforelse
        </div>
    </div>
    @endforeach
</x-app-layout>
