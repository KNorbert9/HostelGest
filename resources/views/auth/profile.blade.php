<x-app-layout>
    <x-slot name="title">Mon profil</x-slot>

    <div class="page-header">
        <div><h1 class="page-title">Mon profil</h1></div>
    </div>

    <div class="max-w-2xl space-y-6">
        {{-- Profile info --}}
        <div class="card">
            <h3 class="card-title mb-4">Informations personnelles</h3>
            @if(session('success'))
            <div class="mb-4 p-3 bg-green-50 text-green-800 rounded-xl text-sm">{{ session('success') }}</div>
            @endif
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2 flex items-center gap-4">
                        <div class="w-16 h-16 bg-hotel-100 rounded-2xl flex items-center justify-center text-hotel-700 font-bold text-2xl flex-shrink-0">
                            {{ substr(auth()->user()->name, 0, 2) }}
                        </div>
                        <div>
                            <p class="font-bold text-gray-800">{{ auth()->user()->name }}</p>
                            <p class="text-sm text-gray-500">{{ auth()->user()->getRoleNames()->first() ?? 'Utilisateur' }}</p>
                        </div>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="form-label">Nom complet *</label>
                        <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" class="form-input" required>
                        @error('name') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="form-input" required>
                        @error('email') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Téléphone</label>
                        <input type="tel" name="phone" value="{{ old('phone', auth()->user()->phone) }}" class="form-input">
                    </div>
                </div>
                <div class="flex justify-end mt-4">
                    <button type="submit" class="btn-primary">Mettre à jour</button>
                </div>
            </form>
        </div>

        {{-- Change password --}}
        <div class="card">
            <h3 class="card-title mb-4">Changer le mot de passe</h3>
            <form action="{{ route('profile.password') }}" method="POST">
                @csrf @method('PUT')
                <div class="space-y-4">
                    <div>
                        <label class="form-label">Mot de passe actuel *</label>
                        <input type="password" name="current_password" class="form-input" required autocomplete="current-password">
                        @error('current_password') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Nouveau mot de passe *</label>
                        <input type="password" name="password" class="form-input" required autocomplete="new-password">
                        @error('password') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Confirmer le nouveau mot de passe *</label>
                        <input type="password" name="password_confirmation" class="form-input" required autocomplete="new-password">
                    </div>
                </div>
                <div class="flex justify-end mt-4">
                    <button type="submit" class="btn-primary">Changer le mot de passe</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
