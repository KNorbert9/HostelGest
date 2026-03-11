<div>
    <div class="page-header">
        <div>
            <h1 class="page-title">Gestion du stock</h1>
            <p class="page-subtitle">Inventaire et mouvements</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="<?php echo e(route('stock.alerts')); ?>" class="btn-secondary relative">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                Alertes
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lowStockCount > 0): ?>
                <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center"><?php echo e($lowStockCount); ?></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </a>
            <a href="<?php echo e(route('stock.create')); ?>" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Nouvel article
            </a>
        </div>
    </div>

    
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
            ['label'=>'Total articles','value'=>$totalItems,    'bg'=>'bg-hotel-600','icon'=>'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
            ['label'=>'Stock suffisant','value'=>$okCount,      'bg'=>'bg-green-500','icon'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['label'=>'Stock bas',      'value'=>$lowCount,     'bg'=>'bg-yellow-500','icon'=>'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
            ['label'=>'Rupture',        'value'=>$outCount,     'bg'=>'bg-red-500',  'icon'=>'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 <?php echo e($s['bg']); ?> rounded-xl flex items-center justify-center text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo e($s['icon']); ?>"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900"><?php echo e($s['value']); ?></p>
                    <p class="text-xs text-gray-500"><?php echo e($s['label']); ?></p>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <div class="card mb-4">
        <div class="flex flex-wrap items-center gap-3">
            <div class="flex-1 min-w-48">
                <input type="text" wire:model.live.debounce.300ms="search"
                       placeholder="Nom, référence..." class="form-input py-2">
            </div>
            <select wire:model.live="categoryFilter" class="form-select py-2 w-auto">
                <option value="">Toutes catégories</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($cat->id); ?>"><?php echo e($cat->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </select>
            <select wire:model.live="statusFilter" class="form-select py-2 w-auto">
                <option value="">Tous les statuts</option>
                <option value="low">Stock bas</option>
                <option value="out">Rupture</option>
                <option value="ok">Suffisant</option>
            </select>
        </div>
    </div>

    
    <div class="card">
        <div class="table-wrapper">
            <table class="data-table">
                <thead><tr>
                    <th>Article</th>
                    <th>Référence</th>
                    <th>Catégorie</th>
                    <th>Fournisseur</th>
                    <th>Stock actuel</th>
                    <th>Niveau</th>
                    <th>Prix unitaire</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr></thead>
                <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <p class="font-medium text-gray-800"><?php echo e($item->name); ?></p>
                    </td>
                    <td class="font-mono text-xs text-gray-500"><?php echo e($item->reference ?? '—'); ?></td>
                    <td class="text-sm"><?php echo e($item->category->name); ?></td>
                    <td class="text-sm text-gray-500"><?php echo e($item->supplier?->name ?? '—'); ?></td>
                    <td>
                        <span class="font-semibold <?php echo e($item->isLowStock() ? 'text-red-600' : 'text-gray-800'); ?>">
                            <?php echo e($item->current_stock); ?> <?php echo e($item->unit); ?>

                        </span>
                        <p class="text-xs text-gray-400">min: <?php echo e($item->minimum_stock); ?></p>
                    </td>
                    <td class="min-w-32">
                        <div class="stock-bar-wrapper">
                            <div class="stock-bar <?php echo e($item->stock_status === 'out' ? 'bg-red-500' : ($item->stock_status === 'low' ? 'bg-yellow-500' : 'bg-green-500')); ?>"
                                 style="width: <?php echo e(min($item->stock_percent, 100)); ?>%"></div>
                        </div>
                        <p class="text-xs text-gray-400 mt-0.5"><?php echo e(min($item->stock_percent, 100)); ?>%</p>
                    </td>
                    <td class="text-sm font-semibold"><?php echo e(number_format($item->unit_price, 0, ',', ' ')); ?> FCFA</td>
                    <td>
                        <span class="badge
                            <?php if($item->stock_status === 'ok'): ?> badge-green
                            <?php elseif($item->stock_status === 'low'): ?> badge-yellow
                            <?php else: ?> badge-red <?php endif; ?>">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->stock_status === 'ok'): ?> Suffisant
                            <?php elseif($item->stock_status === 'low'): ?> Stock bas
                            <?php else: ?> Rupture <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </span>
                    </td>
                    <td>
                        <div class="flex items-center gap-1">
                            <button wire:click="openMovement(<?php echo e($item->id); ?>, 'in')"
                                    class="btn-icon text-green-600 hover:bg-green-50" title="Entrée stock">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            </button>
                            <button wire:click="openMovement(<?php echo e($item->id); ?>, 'out')"
                                    class="btn-icon text-red-500 hover:bg-red-50" title="Sortie stock">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                            </button>
                            <a href="<?php echo e(route('stock.show', $item)); ?>" class="btn-icon text-gray-500 hover:bg-gray-100" title="Historique">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="9" class="text-center py-10 text-gray-400">Aucun article trouvé</td></tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4"><?php echo e($items->links()); ?></div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showMovementModal): ?>
    <div class="modal-overlay" x-data x-init="$el.focus()" @keydown.escape.window="$wire.set('showMovementModal', false)">
        <div class="modal-box max-w-md">
            <div class="flex items-center justify-between mb-4">
                <h2 class="modal-title">
                    <?php echo e($movementType === 'in' ? 'Entrée de stock' : 'Sortie de stock'); ?>

                    — <?php echo e($selectedItem?->name); ?>

                </h2>
                <button wire:click="$set('showMovementModal', false)" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="space-y-4">
                <div>
                    <label class="form-label">Quantité *</label>
                    <input type="number" wire:model="quantity" min="1" class="form-input" placeholder="Quantité">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['quantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($movementType === 'in'): ?>
                <div>
                    <label class="form-label">Prix unitaire (FCFA)</label>
                    <input type="number" wire:model="unitPrice" min="0" class="form-input">
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div>
                    <label class="form-label">Motif</label>
                    <input type="text" wire:model="reason" class="form-input" placeholder="Motif du mouvement...">
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button wire:click="$set('showMovementModal', false)" class="btn-secondary">Annuler</button>
                <button wire:click="saveMovement"
                        class="<?php echo e($movementType === 'in' ? 'btn-success' : 'btn-danger'); ?>">
                    <?php echo e($movementType === 'in' ? 'Enregistrer entrée' : 'Enregistrer sortie'); ?>

                </button>
            </div>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH D:\Projets\Norbert\Laravel\resources\views/livewire/stock/stock-index.blade.php ENDPATH**/ ?>