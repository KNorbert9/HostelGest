<x-app-layout>
    <x-slot name="title">Modifier {{ $client->full_name }}</x-slot>

    <div class="page-header">
        <div><h1 class="page-title">Modifier client</h1></div>
        <a href="{{ route('clients.show', $client) }}" class="btn-secondary">Retour</a>
    </div>

    <div class="max-w-2xl">
        <div class="card">
            <form action="{{ route('clients.update', $client) }}" method="POST">
                @csrf @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Prénom *</label>
                        <input type="text" name="first_name" value="{{ old('first_name', $client->first_name) }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Nom *</label>
                        <input type="text" name="last_name" value="{{ old('last_name', $client->last_name) }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Téléphone *</label>
                        <input type="tel" name="phone" value="{{ old('phone', $client->phone) }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email', $client->email) }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Nationalité</label>
                        <input type="text" name="nationality" value="{{ old('nationality', $client->nationality) }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Statut</label>
                        <select name="status" class="form-select">
                            @foreach(['active'=>'Actif','vip'=>'VIP','blacklisted'=>'Liste noire'] as $v=>$l)
                            <option value="{{ $v }}" {{ old('status', $client->status) === $v ? 'selected' : '' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Type de pièce</label>
                        <select name="id_type" class="form-select">
                            <option value="">—</option>
                            @foreach(['passport'=>'Passeport','id_card'=>"Carte d'identité",'driving_license'=>'Permis de conduire'] as $v=>$l)
                            <option value="{{ $v }}" {{ old('id_type', $client->id_type) === $v ? 'selected' : '' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Numéro de pièce</label>
                        <input type="text" name="id_number" value="{{ old('id_number', $client->id_number) }}" class="form-input">
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-100">
                    <a href="{{ route('clients.show', $client) }}" class="btn-secondary">Annuler</a>
                    <button type="submit" class="btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
