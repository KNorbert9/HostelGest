<x-app-layout>
    <x-slot name="title">Tableau de bord</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Tableau de bord</h1>
            <p class="page-subtitle">Vue d'ensemble — {{ now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}</p>
        </div>
        <a href="{{ route('reservations.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouvelle réservation
        </a>
    </div>

    <livewire:dashboard.dashboard-stats />
</x-app-layout>
