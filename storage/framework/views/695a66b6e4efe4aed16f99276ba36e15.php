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
     <?php $__env->slot('title', null, []); ?> Commande <?php echo e($order->order_number); ?> <?php $__env->endSlot(); ?>

    <div class="page-header">
        <div>
            <h1 class="page-title"><?php echo e($order->order_number); ?></h1>
            <p class="page-subtitle"><?php echo e($order->created_at->format('d/m/Y H:i')); ?></p>
        </div>
        <div class="flex gap-3">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!in_array($order->status, ['served','cancelled'])): ?>
            <form action="<?php echo e(route('restaurant.orders.status', $order)); ?>" method="POST" class="flex gap-2">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <select name="status" class="form-select py-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['pending'=>'En attente','preparing'=>'En préparation','ready'=>'Prêt','served'=>'Servi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v=>$l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($v); ?>" <?php echo e($order->status === $v ? 'selected' : ''); ?>><?php echo e($l); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </select>
                <button type="submit" class="btn-primary">Mettre à jour</button>
            </form>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <a href="<?php echo e(route('restaurant.orders.index')); ?>" class="btn-secondary">Retour</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <div class="card">
                <h3 class="card-title mb-4">Articles commandés</h3>
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead><tr><th>Article</th><th class="text-center">Qté</th><th class="text-right">Prix unit.</th><th class="text-right">Total</th></tr></thead>
                        <tbody>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <p class="font-medium"><?php echo e($item->menuItem->name); ?></p>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->notes): ?> <p class="text-xs text-gray-500"><?php echo e($item->notes); ?></p> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td class="text-center"><?php echo e($item->quantity); ?></td>
                            <td class="text-right text-sm"><?php echo e(number_format($item->unit_price, 0, ',', ' ')); ?> FCFA</td>
                            <td class="text-right font-semibold"><?php echo e(number_format($item->total_price, 0, ',', ' ')); ?> FCFA</td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr><td colspan="3" class="text-right text-gray-500 py-2">Sous-total HT</td><td class="text-right"><?php echo e(number_format($order->subtotal, 0, ',', ' ')); ?> FCFA</td></tr>
                            <tr><td colspan="3" class="text-right text-gray-500">TVA (18%)</td><td class="text-right"><?php echo e(number_format($order->tax_amount, 0, ',', ' ')); ?> FCFA</td></tr>
                            <tr class="font-bold text-lg"><td colspan="3" class="text-right pt-2">TOTAL TTC</td><td class="text-right text-hotel-700 pt-2"><?php echo e(number_format($order->total_amount, 0, ',', ' ')); ?> FCFA</td></tr>
                        </tfoot>
                    </table>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->notes): ?>
                <div class="mt-3 p-3 bg-yellow-50 rounded-xl">
                    <p class="text-xs text-yellow-800 font-medium">Note cuisine:</p>
                    <p class="text-sm text-yellow-900"><?php echo e($order->notes); ?></p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
        <div class="space-y-4">
            <div class="card">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Informations</h3>
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Type</dt>
                        <dd class="font-medium"><?php echo e(['dine_in'=>'Sur place','room_service'=>'Room service','takeaway'=>'Emporter'][$order->type] ?? $order->type); ?></dd>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->restaurantTable): ?>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Table</dt>
                        <dd class="font-medium"><?php echo e($order->restaurantTable->number); ?></dd>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->reservation): ?>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Chambre</dt>
                        <dd class="font-medium"><?php echo e($order->reservation->room->number); ?></dd>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Statut</dt>
                        <dd>
                            <span class="badge
                                <?php if($order->status==='served'): ?> badge-green
                                <?php elseif($order->status==='ready'): ?> badge-blue
                                <?php elseif($order->status==='preparing'): ?> badge-yellow
                                <?php elseif($order->status==='cancelled'): ?> badge-red
                                <?php else: ?> badge-gray <?php endif; ?>">
                                <?php echo e(['pending'=>'En attente','preparing'=>'En préparation','ready'=>'Prêt','served'=>'Servi','cancelled'=>'Annulé'][$order->status]); ?>

                            </span>
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Facturé</dt>
                        <dd><?php echo e($order->is_invoiced ? '✓ Oui' : '✗ Non'); ?></dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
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
<?php /**PATH D:\Projets\Norbert\Laravel\resources\views/restaurant/orders/show.blade.php ENDPATH**/ ?>