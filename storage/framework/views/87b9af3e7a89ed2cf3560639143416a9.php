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
     <?php $__env->slot('title', null, []); ?> Chambre <?php echo e($room->number); ?> <?php $__env->endSlot(); ?>

    <div class="page-header">
        <div>
            <h1 class="page-title">Chambre <?php echo e($room->number); ?></h1>
            <p class="page-subtitle"><?php echo e($room->type->name); ?> · Étage <?php echo e($room->floor); ?></p>
        </div>
        <div class="flex items-center gap-3">
            <a href="<?php echo e(route('rooms.edit', $room)); ?>" class="btn-secondary">Modifier</a>
            <a href="<?php echo e(route('rooms.index')); ?>" class="btn-ghost">Retour</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 space-y-6">
            <div class="card">
                <h3 class="card-title mb-4">Informations</h3>
                <dl class="grid grid-cols-2 gap-4">
                    <div>
                        <dt class="text-xs text-gray-500 uppercase tracking-wide">Numéro</dt>
                        <dd class="text-2xl font-bold text-hotel-700"><?php echo e($room->number); ?></dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-500 uppercase tracking-wide">Type</dt>
                        <dd class="font-semibold"><?php echo e($room->type->name); ?></dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-500 uppercase tracking-wide">Étage</dt>
                        <dd class="font-semibold"><?php echo e($room->floor); ?></dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-500 uppercase tracking-wide">Capacité</dt>
                        <dd class="font-semibold"><?php echo e($room->type->capacity); ?> personnes</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-500 uppercase tracking-wide">Prix / nuit</dt>
                        <dd class="font-semibold text-hotel-700"><?php echo e(number_format($room->price, 0, ',', ' ')); ?> FCFA</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-500 uppercase tracking-wide">Statut</dt>
                        <dd>
                            <span class="badge
                                <?php if($room->status==='available'): ?> badge-green
                                <?php elseif($room->status==='occupied'): ?> badge-red
                                <?php elseif($room->status==='cleaning'): ?> badge-yellow
                                <?php elseif($room->status==='maintenance'): ?> badge-orange
                                <?php else: ?> badge-gray <?php endif; ?>">
                                <?php echo e($room->status_label); ?>

                            </span>
                        </dd>
                    </div>
                </dl>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($room->type->amenities): ?>
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-2">Équipements</p>
                    <div class="flex flex-wrap gap-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $room->type->amenities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $amenity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="px-2 py-1 bg-hotel-50 text-hotel-700 text-xs rounded-lg"><?php echo e($amenity); ?></span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($room->currentReservation): ?>
            <div class="card border-l-4 border-l-red-400">
                <h3 class="card-title mb-3">Réservation en cours</h3>
                <div class="flex items-start justify-between">
                    <div>
                        <p class="font-semibold text-gray-800"><?php echo e($room->currentReservation->client->full_name); ?></p>
                        <p class="text-sm text-gray-500"><?php echo e($room->currentReservation->reservation_number); ?></p>
                        <p class="text-sm mt-1">
                            Arrivée: <strong><?php echo e($room->currentReservation->check_in_date->format('d/m/Y')); ?></strong>
                            · Départ: <strong><?php echo e($room->currentReservation->check_out_date->format('d/m/Y')); ?></strong>
                        </p>
                    </div>
                    <a href="<?php echo e(route('reservations.show', $room->currentReservation)); ?>" class="btn-secondary btn-sm">Voir</a>
                </div>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <div class="card">
                <h3 class="card-title mb-3">Historique des réservations</h3>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $room->reservations()->latest()->take(10)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $res): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                    <div>
                        <p class="text-sm font-medium"><?php echo e($res->client->full_name); ?></p>
                        <p class="text-xs text-gray-500"><?php echo e($res->check_in_date->format('d/m/Y')); ?> → <?php echo e($res->check_out_date->format('d/m/Y')); ?></p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-semibold"><?php echo e(number_format($res->total_amount, 0, ',', ' ')); ?> FCFA</p>
                        <span class="badge badge-sm
                            <?php if($res->status==='checked_out'): ?> badge-green
                            <?php elseif($res->status==='cancelled'): ?> badge-red
                            <?php else: ?> badge-blue <?php endif; ?>">
                            <?php echo e($res->status_label); ?>

                        </span>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-gray-400 text-sm py-4 text-center">Aucune réservation</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        
        <div class="space-y-4">
            <div class="card">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Changer le statut</h3>
                <div class="space-y-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['available'=>['Disponible','bg-green-500'],'cleaning'=>['Nettoyage','bg-yellow-500'],'maintenance'=>['Maintenance','bg-orange-500']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s=>[$l,$bg]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($room->status !== $s): ?>
                    <form action="<?php echo e(route('rooms.status', $room)); ?>" method="POST">
                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <input type="hidden" name="status" value="<?php echo e($s); ?>">
                        <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded-lg border border-gray-200 hover:bg-gray-50 text-sm text-left">
                            <span class="w-2 h-2 rounded-full <?php echo e($bg); ?>"></span>
                            <?php echo e($l); ?>

                        </button>
                    </form>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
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
<?php /**PATH D:\Projets\Norbert\Laravel\resources\views/rooms/show.blade.php ENDPATH**/ ?>