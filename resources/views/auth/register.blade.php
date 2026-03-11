<x-app-layout>
    <x-slot name="title">Créer un compte utilisateur</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Nouvel utilisateur</h1>
            <p class="page-subtitle">Créer un compte pour un membre du personnel</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn-secondary">Retour</a>
    </div>

    <div class="max-w-2xl">
        <div class="card">

            @if($errors->any())
                <div class="alert-error mb-6">
                    <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"/>
                    </svg>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                {{-- Nom complet --}}
                <div class="form-group">
                    <label class="form-label" for="name">Nom complet <span class="text-red-500">*</span></label>
                    <input
                        type="text" id="name" name="name"
                        value="{{ old('name') }}"
                        class="form-input @error('name') border-red-400 @enderror"
                        placeholder="Prénom Nom"
                        autofocus required
                    >
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                {{-- Email --}}
                <div class="form-group">
                    <label class="form-label" for="email">Adresse e-mail <span class="text-red-500">*</span></label>
                    <input
                        type="email" id="email" name="email"
                        value="{{ old('email') }}"
                        class="form-input @error('email') border-red-400 @enderror"
                        placeholder="utilisateur@hostelgest.com"
                        required
                    >
                    @error('email') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                {{-- Téléphone --}}
                <div class="form-group">
                    <label class="form-label" for="phone">Téléphone</label>
                    <input
                        type="tel" id="phone" name="phone"
                        value="{{ old('phone') }}"
                        class="form-input @error('phone') border-red-400 @enderror"
                        placeholder="+225 00 00 00 00 00"
                    >
                    @error('phone') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                {{-- Rôle --}}
                <div class="form-group">
                    <label class="form-label" for="role">Rôle <span class="text-red-500">*</span></label>
                    <select id="role" name="role" class="form-select @error('role') border-red-400 @enderror" required>
                        <option value="">-- Sélectionner un rôle --</option>
                        <option value="admin"         {{ old('role') === 'admin'         ? 'selected' : '' }}>Administrateur</option>
                        <option value="manager"       {{ old('role') === 'manager'       ? 'selected' : '' }}>Manager</option>
                        <option value="receptionist"  {{ old('role') === 'receptionist'  ? 'selected' : '' }}>Réceptionniste</option>
                        <option value="restaurateur"  {{ old('role') === 'restaurateur'  ? 'selected' : '' }}>Restaurateur</option>
                        <option value="housekeeper"   {{ old('role') === 'housekeeper'   ? 'selected' : '' }}>Gouvernante</option>
                        <option value="accountant"    {{ old('role') === 'accountant'    ? 'selected' : '' }}>Comptable</option>
                    </select>
                    @error('role') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <hr class="border-gray-100">

                {{-- Mot de passe --}}
                <div class="form-group" x-data="{ show: false }">
                    <label class="form-label" for="password">Mot de passe <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input
                            :type="show ? 'text' : 'password'"
                            id="password" name="password"
                            class="form-input pr-10 @error('password') border-red-400 @enderror"
                            placeholder="Minimum 8 caractères"
                            required
                        >
                        <button type="button" @click="show = !show"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg x-show="show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                    @error('password') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                {{-- Confirmation --}}
                <div class="form-group" x-data="{ show: false }">
                    <label class="form-label" for="password_confirmation">Confirmer le mot de passe <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input
                            :type="show ? 'text' : 'password'"
                            id="password_confirmation" name="password_confirmation"
                            class="form-input pr-10"
                            placeholder="Répéter le mot de passe"
                            required
                        >
                        <button type="button" @click="show = !show"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg x-show="show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Compte actif --}}
                <div class="flex items-center gap-3">
                    <input type="checkbox" id="is_active" name="is_active" value="1"
                           class="rounded border-gray-300 text-hotel-600 focus:ring-hotel-500"
                           {{ old('is_active', '1') ? 'checked' : '' }}>
                    <label for="is_active" class="text-sm text-gray-700 cursor-pointer">
                        Compte actif (l'utilisateur peut se connecter immédiatement)
                    </label>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ route('dashboard') }}" class="btn-secondary">Annuler</a>
                    <button type="submit" class="btn-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                        Créer le compte
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
