<div>
    <div class="page-header">
        <div>
            <h1 class="page-title">Chambres</h1>
            <p class="page-subtitle">Gestion et statut des chambres</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="<?php echo e(route('room-types.index')); ?>" class="btn-secondary">Types de chambres</a>
            <a href="<?php echo e(route('rooms.create')); ?>" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Ajouter
            </a>
        </div>
    </div>

    
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
            ['label'=>'Disponibles','key'=>'available','bg'=>'bg-green-500'],
            ['label'=>'Occupées',   'key'=>'occupied',  'bg'=>'bg-red-500'],
            ['label'=>'Nettoyage',  'key'=>'cleaning',  'bg'=>'bg-yellow-500'],
            ['label'=>'Maintenance','key'=>'maintenance','bg'=>'bg-orange-500'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <button wire:click="$set('statusFilter','<?php echo e($statusFilter === $s['key'] ? '' : $s['key']); ?>')"
                class="card p-4 text-left hover:shadow-card-hover transition-all <?php echo e($statusFilter === $s['key'] ? 'ring-2 ring-hotel-500' : ''); ?>">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 <?php echo e($s['bg']); ?> rounded-xl flex items-center justify-center text-white font-bold text-lg">
                    <?php echo e($stats[$s['key']]); ?>

                </div>
                <p class="text-sm font-medium text-gray-600"><?php echo e($s['label']); ?></p>
            </div>
        </button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <div class="card mb-4">
        <div class="flex flex-wrap items-center gap-3">
            <div class="flex-1 min-w-48">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Numéro de chambre..." class="form-input py-2">
            </div>
            <select wire:model.live="typeFilter" class="form-select py-2 w-auto">
                <option value="">Tous les types</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($type->id); ?>"><?php echo e($type->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </select>
            <div class="flex items-center bg-gray-100 rounded-xl p-1 gap-1">
                <button wire:click="$set('viewMode','grid')" class="p-1.5 rounded-lg <?php echo e($viewMode==='grid' ? 'bg-white shadow-sm' : 'text-gray-400'); ?>">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                </button>
                <button wire:click="$set('viewMode','table')" class="p-1.5 rounded-lg <?php echo e($viewMode==='table' ? 'bg-white shadow-sm' : 'text-gray-400'); ?>">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                </button>
            </div>
        </div>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($viewMode === 'grid'): ?>
    <div class="rooms-grid mb-4">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="room-card <?php echo e($room->status); ?> cursor-pointer" x-data="dropdown()"
             @click="if(!open) window.location='<?php echo e(route('rooms.show', $room)); ?>'">
            <div class="flex items-start justify-between mb-2">
                <span class="text-xl font-bold text-gray-800"><?php echo e($room->number); ?></span>
                <div class="relative" @click.stop>
                    <button @click="toggle()" class="p-1 rounded hover:bg-gray-100 text-gray-400">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/></svg>
                    </button>
                    <div x-show="open" @click.outside="close()" x-transition
                         class="absolute right-0 top-6 bg-white rounded-xl shadow-xl border border-gray-100 z-20 w-44 overflow-hidden">
                        <a href="<?php echo e(route('rooms.show', $room)); ?>" class="flex items-center gap-2 px-3 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                            Voir détails
                        </a>
                        <a href="<?php echo e(route('rooms.edit', $room)); ?>" class="flex items-center gap-2 px-3 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                            Modifier
                        </a>
                        <div class="border-t border-gray-100 my-1"></div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['available'=>'Disponible','cleaning'=>'Nettoyage','maintenance'=>'Maintenance']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s=>$l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($room->status !== $s): ?>
                            <button wire:click="updateStatus(<?php echo e($room->id); ?>,'<?php echo e($s); ?>')" @click="close()"
                                    class="flex items-center gap-2 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 w-full text-left">
                                → <?php echo e($l); ?>

                            </button>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
            <p class="text-xs text-gray-500 mb-3"><?php echo e($room->type->name); ?></p>
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-gray-500">Étage <?php echo e($room->floor); ?></span>
                <span class="badge
                    <?php if($room->status==='available'): ?> badge-green
                    <?php elseif($room->status==='occupied'): ?> badge-red
                    <?php elseif($room->status==='cleaning'): ?> badge-yellow
                    <?php elseif($room->status==='maintenance'): ?> badge-orange
                    <?php else: ?> badge-blue <?php endif; ?>">
                    <?php echo e($room->status_label); ?>

                </span>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($room->currentReservation): ?>
            <div class="mt-2 pt-2 border-t border-gray-100">
                <p class="text-xs text-gray-500 truncate"><?php echo e($room->currentReservation->client->full_name); ?></p>
                <p class="text-xs text-gray-400">Départ: <?php echo e($room->currentReservation->check_out_date->format('d/m')); ?></p>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <p class="text-xs font-semibold text-hotel-600 mt-2"><?php echo e(number_format($room->price, 0, ',', ' ')); ?> FCFA/nuit</p>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-span-full empty-state">
            <p class="empty-title">Aucune chambre trouvée</p>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
    <?php else: ?>
    
    <div class="card">
        <div class="table-wrapper">
            <table class="data-table">
                <thead><tr>
                    <th>N°</th><th>Type</th><th>Étage</th><th>Statut</th><th>Prix/nuit</th><th>Client actuel</th><th>Actions</th>
                </tr></thead>
                <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="font-bold text-hotel-600 text-lg"><?php echo e($room->number); ?></td>
                    <td class="text-sm"><?php echo e($room->type->name); ?></td>
                    <td class="text-sm text-gray-500"><?php echo e($room->floor); ?></td>
                    <td>
                        <select wire:change="updateStatus(<?php echo e($room->id); ?>, $event.target.value)"
                                class="text-xs border-0 bg-transparent font-medium cursor-pointer focus:ring-0 p-0
                                <?php echo e($room->status==='available' ? 'text-green-700' : ($room->status==='occupied' ? 'text-red-700' : ($room->status==='cleaning' ? 'text-yellow-700' : 'text-orange-700'))); ?>">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['available'=>'Disponible','occupied'=>'Occupée','cleaning'=>'Nettoyage','maintenance'=>'Maintenance','reserved'=>'Réservée']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v=>$l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($v); ?>" <?php echo e($room->status===$v ? 'selected' : ''); ?>><?php echo e($l); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </select>
                    </td>
                    <td class="font-semibold text-sm"><?php echo e(number_format($room->price, 0, ',', ' ')); ?> FCFA</td>
                    <td class="text-sm text-gray-500"><?php echo e($room->currentReservation?->client->full_name ?? '—'); ?></td>
                    <td>
                        <div class="flex items-center gap-1">
                            <a href="<?php echo e(route('rooms.show', $room)); ?>" class="btn-icon text-gray-500 hover:bg-gray-100">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            <a href="<?php echo e(route('rooms.edit', $room)); ?>" class="btn-icon text-blue-500 hover:bg-blue-50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-center py-10 text-gray-400">Aucune chambre</td></tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <div class="mt-4"><?php echo e($rooms->links()); ?></div>
</div>
<?php /**PATH D:\Projets\Norbert\Laravel\resources\views/livewire/rooms/room-index.blade.php ENDPATH**/ ?>