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
     <?php $__env->slot('title', null, []); ?> <?php echo e($client->full_name); ?> <?php $__env->endSlot(); ?>

    <div class="page-header">
        <div>
            <h1 class="page-title"><?php echo e($client->full_name); ?></h1>
            <p class="page-subtitle">Profil client</p>
        </div>
        <div class="flex gap-3">
            <a href="<?php echo e(route('clients.edit', $client)); ?>" class="btn-secondary">Modifier</a>
            <a href="<?php echo e(route('reservations.create')); ?>?client_id=<?php echo e($client->id); ?>" class="btn-primary">Nouvelle réservation</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="space-y-4">
            <div class="card text-center">
                <div class="w-20 h-20 bg-hotel-100 rounded-2xl flex items-center justify-center text-hotel-700 font-bold text-3xl mx-auto mb-3">
                    <?php echo e($client->initials); ?>

                </div>
                <h2 class="font-bold text-xl text-gray-800"><?php echo e($client->full_name); ?></h2>
                <p class="text-sm text-gray-500 mb-3"><?php echo e($client->nationality ?? ''); ?></p>
                <span class="badge badge-lg
                    <?php if($client->status==='vip'): ?> badge-gold
                    <?php elseif($client->status==='active'): ?> badge-green
                    <?php else: ?> badge-red <?php endif; ?>">
                    <?php echo e($client->status === 'vip' ? '⭐ VIP' : ($client->status === 'active' ? 'Actif' : 'Blacklisté')); ?>

                </span>
            </div>
            <div class="card">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Coordonnées</h3>
                <div class="space-y-2 text-sm text-gray-600">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <?php echo e($client->phone); ?>

                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($client->email): ?>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <?php echo e($client->email); ?>

                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($client->id_type): ?>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/></svg>
                        <?php echo e(strtoupper($client->id_type)); ?>: <?php echo e($client->id_number); ?>

                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
            <div class="card">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Statistiques</h3>
                <div class="grid grid-cols-2 gap-3">
                    <div class="text-center p-3 bg-hotel-50 rounded-xl">
                        <p class="text-2xl font-bold text-hotel-700"><?php echo e($client->stays_count); ?></p>
                        <p class="text-xs text-gray-500">Séjours</p>
                    </div>
                    <div class="text-center p-3 bg-green-50 rounded-xl">
                        <p class="text-lg font-bold text-green-700"><?php echo e(number_format($client->total_spent/1000, 0)); ?>k</p>
                        <p class="text-xs text-gray-500">FCFA dépensés</p>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="lg:col-span-2">
            <div class="card">
                <div class="card-header mb-4">
                    <h3 class="card-title">Historique des séjours</h3>
                    <a href="<?php echo e(route('reservations.create')); ?>?client_id=<?php echo e($client->id); ?>" class="btn-primary btn-sm">+ Réserver</a>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $client->reservations()->with('room.type')->latest()->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $res): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl mb-2 hover:bg-gray-100 transition-colors">
                    <div>
                        <p class="font-semibold text-sm"><?php echo e($res->reservation_number); ?></p>
                        <p class="text-xs text-gray-500">
                            Ch. <?php echo e($res->room->number); ?> · <?php echo e($res->check_in_date->format('d/m/Y')); ?> → <?php echo e($res->check_out_date->format('d/m/Y')); ?>

                            · <?php echo e($res->total_nights); ?> nuit(s)
                        </p>
                    </div>
                    <div class="text-right flex items-center gap-3">
                        <div>
                            <p class="font-bold text-sm"><?php echo e(number_format($res->total_amount, 0, ',', ' ')); ?> FCFA</p>
                            <span class="badge badge-sm
                                <?php if($res->status==='checked_out'): ?> badge-green
                                <?php elseif($res->status==='checked_in'): ?> badge-green
                                <?php elseif($res->status==='cancelled'): ?> badge-red
                                <?php else: ?> badge-blue <?php endif; ?>">
                                <?php echo e($res->status_label); ?>

                            </span>
                        </div>
                        <a href="<?php echo e(route('reservations.show', $res)); ?>" class="btn-icon text-gray-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="empty-state py-8"><p class="empty-title">Aucun séjour enregistré</p></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
<?php /**PATH D:\Projets\Norbert\Laravel\resources\views/clients/show.blade.php ENDPATH**/ ?>