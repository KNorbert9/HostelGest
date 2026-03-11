<div>
    <div class="page-header">
        <div>
            <h1 class="page-title">Réservations</h1>
            <p class="page-subtitle">Gestion des réservations</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="<?php echo e(route('reservations.create')); ?>" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Nouvelle réservation
            </a>
        </div>
    </div>

    
    <div class="flex flex-wrap gap-2 mb-4">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
            ''            => ['label'=>'Toutes',       'color'=>'bg-gray-500'],
            'pending'     => ['label'=>'En attente',   'color'=>'bg-yellow-500'],
            'confirmed'   => ['label'=>'Confirmées',   'color'=>'bg-blue-500'],
            'checked_in'  => ['label'=>'Arrivées',     'color'=>'bg-green-500'],
            'checked_out' => ['label'=>'Parties',      'color'=>'bg-gray-400'],
            'cancelled'   => ['label'=>'Annulées',     'color'=>'bg-red-500'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $info): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <button wire:click="$set('statusFilter','<?php echo e($key); ?>')"
                class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-sm font-medium transition-all
                <?php echo e($statusFilter === $key ? 'bg-hotel-600 text-white shadow' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'); ?>">
            <span class="w-2 h-2 rounded-full <?php echo e($info['color']); ?>"></span>
            <?php echo e($info['label']); ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($counts[$key]) && $counts[$key] > 0): ?>
            <span class="bg-white/20 text-xs px-1.5 py-0.5 rounded-full"><?php echo e($counts[$key]); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <div class="card mb-4">
        <div class="flex flex-wrap items-center gap-3">
            <div class="flex-1 min-w-48">
                <input type="text" wire:model.live.debounce.300ms="search"
                       placeholder="Numéro, client, chambre..." class="form-input py-2">
            </div>
            <select wire:model.live="dateFilter" class="form-select py-2 w-auto">
                <option value="">Toutes les dates</option>
                <option value="today">Aujourd'hui</option>
                <option value="tomorrow">Demain</option>
                <option value="week">Cette semaine</option>
                <option value="month">Ce mois</option>
            </select>
            <select wire:model.live="sortBy" class="form-select py-2 w-auto">
                <option value="created_at">Date création</option>
                <option value="check_in_date">Date arrivée</option>
                <option value="check_out_date">Date départ</option>
                <option value="total_amount">Montant</option>
            </select>
        </div>
    </div>

    
    <div class="card">
        <div class="table-wrapper">
            <table class="data-table">
                <thead><tr>
                    <th>N° Réservation</th>
                    <th>Client</th>
                    <th>Chambre</th>
                    <th>Arrivée</th>
                    <th>Départ</th>
                    <th>Nuits</th>
                    <th>Montant</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr></thead>
                <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $res): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="font-mono text-sm font-semibold text-hotel-700"><?php echo e($res->reservation_number); ?></td>
                    <td>
                        <div>
                            <p class="text-sm font-medium text-gray-800"><?php echo e($res->client->full_name); ?></p>
                            <p class="text-xs text-gray-500"><?php echo e($res->client->phone); ?></p>
                        </div>
                    </td>
                    <td class="font-bold text-gray-700"><?php echo e($res->room->number); ?></td>
                    <td class="text-sm"><?php echo e($res->check_in_date->format('d/m/Y')); ?></td>
                    <td class="text-sm"><?php echo e($res->check_out_date->format('d/m/Y')); ?></td>
                    <td class="text-center text-sm"><?php echo e($res->total_nights); ?></td>
                    <td class="text-sm font-semibold"><?php echo e(number_format($res->total_amount, 0, ',', ' ')); ?> FCFA</td>
                    <td>
                        <span class="badge
                            <?php if($res->status==='pending'): ?> badge-yellow
                            <?php elseif($res->status==='confirmed'): ?> badge-blue
                            <?php elseif($res->status==='checked_in'): ?> badge-green
                            <?php elseif($res->status==='checked_out'): ?> badge-gray
                            <?php elseif($res->status==='cancelled'): ?> badge-red
                            <?php else: ?> badge-gray <?php endif; ?>">
                            <?php echo e($res->status_label); ?>

                        </span>
                    </td>
                    <td>
                        <div class="flex items-center gap-1" x-data="dropdown()">
                            <a href="<?php echo e(route('reservations.show', $res)); ?>" class="btn-icon text-gray-500 hover:bg-gray-100" title="Voir">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($res->status === 'confirmed'): ?>
                            <button wire:click="checkIn(<?php echo e($res->id); ?>)"
                                    wire:confirm="Confirmer l'arrivée de <?php echo e($res->client->full_name); ?> ?"
                                    class="btn-icon text-green-600 hover:bg-green-50" title="Check-in">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                            </button>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($res->status === 'checked_in'): ?>
                            <a href="<?php echo e(route('reservations.checkout', $res)); ?>" class="btn-icon text-blue-600 hover:bg-blue-50" title="Check-out">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            </a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($res->status, ['pending','confirmed'])): ?>
                            <button wire:click="cancel(<?php echo e($res->id); ?>)"
                                    wire:confirm="Annuler cette réservation ?"
                                    class="btn-icon text-red-500 hover:bg-red-50" title="Annuler">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="9" class="text-center py-10 text-gray-400">Aucune réservation trouvée</td></tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4"><?php echo e($reservations->links()); ?></div>
</div>
<?php /**PATH D:\Projets\Norbert\Laravel\resources\views/livewire/reservations/reservation-index.blade.php ENDPATH**/ ?>