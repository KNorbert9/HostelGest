<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('title', null, []); ?> <?php echo e($item->name); ?> <?php $__env->endSlot(); ?>

    <div class="page-header">
        <div>
            <h1 class="page-title"><?php echo e($item->name); ?></h1>
            <p class="page-subtitle"><?php echo e($item->category->name); ?> <?php echo e($item->reference ? '· ' . $item->reference : ''); ?></p>
        </div>
        <div class="flex gap-3">
            <a href="<?php echo e(route('stock.index')); ?>" class="btn-secondary">Retour</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="space-y-4">
            <div class="card">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Niveau de stock</h3>
                <div class="text-center mb-4">
                    <p class="text-4xl font-bold <?php echo e($item->isLowStock() ? 'text-red-600' : 'text-green-600'); ?>">
                        <?php echo e($item->current_stock); ?>

                    </p>
                    <p class="text-gray-500 text-sm"><?php echo e($item->unit); ?></p>
                </div>
                <div class="stock-bar-wrapper mb-2">
                    <div class="stock-bar <?php echo e($item->stock_status === 'out' ? 'bg-red-500' : ($item->stock_status === 'low' ? 'bg-yellow-500' : 'bg-green-500')); ?>"
                         style="width: <?php echo e(min($item->stock_percent, 100)); ?>%"></div>
                </div>
                <p class="text-xs text-gray-500 text-center">Minimum: <?php echo e($item->minimum_stock); ?> <?php echo e($item->unit); ?></p>
                <div class="mt-4 grid grid-cols-2 gap-2">
                    <button onclick="document.getElementById('in-modal').classList.remove('hidden')" class="btn-success w-full justify-center text-sm">+ Entrée</button>
                    <button onclick="document.getElementById('out-modal').classList.remove('hidden')" class="btn-danger w-full justify-center text-sm">− Sortie</button>
                </div>
            </div>
            <div class="card">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Infos article</h3>
                <dl class="space-y-2 text-sm">
                    <div><dt class="text-xs text-gray-500">Prix unitaire</dt><dd class="font-semibold"><?php echo e(number_format($item->unit_price, 0, ',', ' ')); ?> FCFA</dd></div>
                    <div><dt class="text-xs text-gray-500">Valeur stock</dt><dd class="font-semibold"><?php echo e(number_format($item->current_stock * $item->unit_price, 0, ',', ' ')); ?> FCFA</dd></div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->supplier): ?><div><dt class="text-xs text-gray-500">Fournisseur</dt><dd><?php echo e($item->supplier->name); ?></dd></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </dl>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="card">
                <h3 class="card-title mb-4">Historique des mouvements</h3>
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead><tr><th>Date</th><th>Type</th><th>Qté</th><th>Stock après</th><th>Motif</th><th>Par</th></tr></thead>
                        <tbody>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $movements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="text-sm"><?php echo e($mov->movement_date->format('d/m/Y H:i')); ?></td>
                            <td>
                                <span class="badge <?php echo e($mov->type === 'in' ? 'badge-green' : ($mov->type === 'out' ? 'badge-red' : 'badge-blue')); ?>">
                                    <?php echo e($mov->type_label); ?>

                                </span>
                            </td>
                            <td class="font-semibold <?php echo e($mov->type === 'in' ? 'text-green-700' : 'text-red-700'); ?>">
                                <?php echo e($mov->type === 'in' ? '+' : '-'); ?><?php echo e($mov->quantity); ?>

                            </td>
                            <td class="text-sm font-medium"><?php echo e($mov->stock_after); ?> <?php echo e($item->unit); ?></td>
                            <td class="text-xs text-gray-500"><?php echo e($mov->reason ?? '—'); ?></td>
                            <td class="text-xs text-gray-500"><?php echo e($mov->user?->name ?? '—'); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="6" class="text-center py-8 text-gray-400">Aucun mouvement</td></tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4"><?php echo e($movements->links()); ?></div>
            </div>
        </div>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['in'=>['Entrée de stock','btn-success','Enregistrer entrée'], 'out'=>['Sortie de stock','btn-danger','Enregistrer sortie']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type=>[$title,$btn,$btnLabel]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div id="<?php echo e($type); ?>-modal" class="modal-overlay hidden">
        <div class="modal-box max-w-sm">
            <h2 class="modal-title mb-4"><?php echo e($title); ?></h2>
            <form action="<?php echo e(route('stock.movement', $item)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="type" value="<?php echo e($type); ?>">
                <div class="space-y-3">
                    <div>
                        <label class="form-label">Quantité *</label>
                        <input type="number" name="quantity" min="1" class="form-input" required>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($type === 'in'): ?>
                    <div>
                        <label class="form-label">Prix unitaire (FCFA)</label>
                        <input type="number" name="unit_price" value="<?php echo e($item->unit_price); ?>" min="0" class="form-input">
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div>
                        <label class="form-label">Motif</label>
                        <input type="text" name="reason" class="form-input" placeholder="Motif du mouvement">
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-4">
                    <button type="button" onclick="document.getElementById('<?php echo e($type); ?>-modal').classList.add('hidden')" class="btn-secondary">Annuler</button>
                    <button type="submit" class="<?php echo e($btn); ?>"><?php echo e($btnLabel); ?></button>
                </div>
            </form>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH D:\Projets\Norbert\Laravel\resources\views/stock/show.blade.php ENDPATH**/ ?>