<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Connexion' }} — {{ config('app.name', 'Hôtel Manager') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="h-full bg-hotel-600" x-data>

<div class="min-h-screen flex">
    {{-- Left panel – branding --}}
    <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-hotel-700 via-hotel-600 to-hotel-800 relative overflow-hidden">
        {{-- Background pattern --}}
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-10 left-10 w-40 h-40 border-2 border-white rounded-full"></div>
            <div class="absolute top-32 left-32 w-24 h-24 border border-white rounded-full"></div>
            <div class="absolute bottom-20 right-20 w-56 h-56 border-2 border-white rounded-3xl rotate-12"></div>
            <div class="absolute bottom-40 right-40 w-32 h-32 border border-white rounded-2xl rotate-6"></div>
        </div>

        <div class="relative z-10 flex flex-col justify-center px-16 text-white">
            {{-- Logo --}}
            <div class="flex items-center gap-4 mb-12">
                <div class="w-14 h-14 bg-gold-500 rounded-2xl flex items-center justify-center shadow-xl">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold">{{ config('hotel.name', 'Hôtel Manager') }}</h1>
                    <p class="text-blue-200 text-sm">Système de gestion hôtelière</p>
                </div>
            </div>

            {{-- Features list --}}
            <div class="space-y-6">
                @foreach([
                    ['icon' => '📅', 'title' => 'Gestion des réservations', 'text' => 'Calendrier interactif, check-in/check-out simplifié'],
                    ['icon' => '📊', 'title' => 'Statistiques en temps réel', 'text' => 'Taux d\'occupation, revenus, performances'],
                    ['icon' => '👥', 'title' => 'Gestion du personnel', 'text' => 'Planning, congés, rôles et permissions'],
                    ['icon' => '📦', 'title' => 'Gestion des stocks', 'text' => 'Inventaire, alertes, approvisionnement'],
                ] as $feature)
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 bg-white/15 rounded-xl flex items-center justify-center text-xl flex-shrink-0">
                        {{ $feature['icon'] }}
                    </div>
                    <div>
                        <p class="font-semibold text-white">{{ $feature['title'] }}</p>
                        <p class="text-blue-200 text-sm">{{ $feature['text'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Right panel – form --}}
    <div class="flex-1 flex items-center justify-center p-8 bg-gray-50">
        <div class="w-full max-w-md">
            {{-- Mobile logo --}}
            <div class="lg:hidden flex items-center gap-3 mb-8 justify-center">
                <div class="w-12 h-12 bg-hotel-600 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <span class="text-xl font-bold text-hotel-600">{{ config('hotel.name', 'Hôtel Manager') }}</span>
            </div>

            {{ $slot }}
        </div>
    </div>
</div>

@livewireScripts
@stack('scripts')
</body>
</html>
