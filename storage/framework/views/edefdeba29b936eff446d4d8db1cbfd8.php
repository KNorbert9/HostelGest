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
     <?php $__env->slot('title', null, []); ?> Commandes restaurant <?php $__env->endSlot(); ?>

    <div class="page-header">
        <div>
            <h1 class="page-title">Commandes</h1>
            <p class="page-subtitle">Restaurant & Bar</p>
        </div>
        <a href="<?php echo e(route('restaurant.orders.create')); ?>" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouvelle commande
        </a>
    </div>

    
    <div class="card mb-6">
        <h3 class="card-title mb-3">Tables</h3>
        <div class="grid grid-cols-3 sm:grid-cols-5 lg:grid-cols-7 gap-2">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $tables; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $table): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="text-center p-3 rounded-xl border-2 cursor-pointer transition-all
                <?php echo e($table->status === 'available' ? 'border-green-200 bg-green-50 hover:bg-green-100' :
                   ($table->status === 'occupied' ? 'border-red-200 bg-red-50' : 'border-yellow-200 bg-yellow-50')); ?>">
                <p class="font-bold text-lg <?php echo e($table->status === 'available' ? 'text-green-700' : ($table->status === 'occupied' ? 'text-red-700' : 'text-yellow-700')); ?>">
                    <?php echo e($table->number); ?>

                </p>
                <p class="text-xs text-gray-500"><?php echo e($table->capacity); ?>p</p>
                <span class="text-xs <?php echo e($table->status === 'available' ? 'text-green-600' : ($table->status === 'occupied' ? 'text-red-600' : 'text-yellow-600')); ?>">
                    <?php echo e($table->status_label); ?>

                </span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 mb-6">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $activeOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card border-l-4 <?php echo e($order->status === 'pending' ? 'border-l-yellow-400' : ($order->status === 'preparing' ? 'border-l-blue-400' : 'border-l-green-400')); ?>">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <p class="font-bold text-hotel-700"><?php echo e($order->order_number); ?></p>
                    <p class="text-xs text-gray-500">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->restaurantTable): ?> Table <?php echo e($order->restaurantTable->number); ?>

                        <?php elseif($order->type === 'room_service'): ?> Room service Ch.<?php echo e($order->reservation?->room?->number); ?>

                        <?php else: ?> Emporter
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </p>
                </div>
                <select wire:ignore onchange="updateOrderStatus(<?php echo e($order->id); ?>, this.value)"
                        class="text-xs border border-gray-200 rounded-lg px-2 py-1 cursor-pointer
                        <?php echo e($order->status === 'pending' ? 'text-yellow-700 bg-yellow-50' :
                           ($order->status === 'preparing' ? 'text-blue-700 bg-blue-50' :
                            ($order->status === 'ready' ? 'text-green-700 bg-green-50' : 'text-gray-600'))); ?>">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['pending'=>'En attente','preparing'=>'En préparation','ready'=>'Prêt','served'=>'Servi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v=>$l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($v); ?>" <?php echo e($order->status === $v ? 'selected' : ''); ?>><?php echo e($l); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </select>
            </div>
            <div class="space-y-1 mb-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $order->items->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <p class="text-xs text-gray-600"><?php echo e($item->quantity); ?>x <?php echo e($item->menuItem->name); ?></p>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->items->count() > 3): ?>
                <p class="text-xs text-gray-400">+<?php echo e($order->items->count() - 3); ?> autres</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <div class="flex justify-between items-center">
                <p class="font-bold text-hotel-700"><?php echo e(number_format($order->total_amount, 0, ',', ' ')); ?> FCFA</p>
                <a href="<?php echo e(route('restaurant.orders.show', $order)); ?>" class="btn-secondary btn-sm">Détails</a>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-span-full empty-state py-8">
            <p class="empty-title">Aucune commande active</p>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <div class="card">
        <div class="card-header mb-3">
            <h3 class="card-title">Historique</h3>
            <form method="GET" class="flex gap-2">
                <select name="status" class="form-select py-1.5 text-sm w-auto" onchange="this.form.submit()">
                    <option value="">Tous</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['pending'=>'Attente','preparing'=>'Préparation','ready'=>'Prêt','served'=>'Servi','cancelled'=>'Annulé']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v=>$l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($v); ?>" <?php echo e(request('status') === $v ? 'selected' : ''); ?>><?php echo e($l); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </select>
            </form>
        </div>
        <div class="table-wrapper">
            <table class="data-table">
                <thead><tr>
                    <th>N° Commande</th><th>Table/Type</th><th>Articles</th><th>Total</th><th>Statut</th><th>Heure</th><th>Actions</th>
                </tr></thead>
                <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="font-mono text-sm font-semibold"><?php echo e($order->order_number); ?></td>
                    <td class="text-sm">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->restaurantTable): ?> T.<?php echo e($order->restaurantTable->number); ?>

                        <?php elseif($order->type === 'room_service'): ?> Room Service
                        <?php else: ?> À emporter <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </td>
                    <td class="text-sm text-gray-500"><?php echo e($order->items->count()); ?> article(s)</td>
                    <td class="font-semibold text-sm"><?php echo e(number_format($order->total_amount, 0, ',', ' ')); ?> FCFA</td>
                    <td>
                        <span class="badge
                            <?php if($order->status==='served'): ?> badge-green
                            <?php elseif($order->status==='ready'): ?> badge-blue
                            <?php elseif($order->status==='preparing'): ?> badge-yellow
                            <?php elseif($order->status==='cancelled'): ?> badge-red
                            <?php else: ?> badge-gray <?php endif; ?>">
                            <?php echo e(['pending'=>'Attente','preparing'=>'Préparation','ready'=>'Prêt','served'=>'Servi','cancelled'=>'Annulé'][$order->status] ?? $order->status); ?>

                        </span>
                    </td>
                    <td class="text-xs text-gray-500"><?php echo e($order->created_at->format('H:i')); ?></td>
                    <td>
                        <a href="<?php echo e(route('restaurant.orders.show', $order)); ?>" class="btn-icon text-gray-500 hover:bg-gray-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-center py-8 text-gray-400">Aucune commande</td></tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4"><?php echo e($orders->links()); ?></div>

    <?php $__env->startPush('scripts'); ?>
    <script>
    function updateOrderStatus(id, status) {
        fetch(`/restaurant/orders/${id}/status`, {
            method: 'PATCH',
            headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
            body: JSON.stringify({status})
        }).then(r => r.json()).then(d => { if(d.success) window.location.reload(); });
    }
    </script>
    <?php $__env->stopPush(); ?>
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
<?php /**PATH D:\Projets\Norbert\Laravel\resources\views/restaurant/orders/index.blade.php ENDPATH**/ ?>