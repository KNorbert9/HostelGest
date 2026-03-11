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
     <?php $__env->slot('title', null, []); ?> Types de chambres <?php $__env->endSlot(); ?>

    <div class="page-header">
        <div>
            <h1 class="page-title">Types de chambres</h1>
            <p class="page-subtitle">Catégories et tarifs</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="<?php echo e(route('rooms.index')); ?>" class="btn-secondary">Chambres</a>
            <button onclick="document.getElementById('modal-create').classList.remove('hidden')" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Nouveau type
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card hover:shadow-card-hover transition-all">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <h3 class="font-bold text-gray-800 text-lg"><?php echo e($type->name); ?></h3>
                    <p class="text-xs text-gray-500">Capacité: <?php echo e($type->capacity); ?> personnes</p>
                </div>
                <div class="flex gap-1">
                    <a href="<?php echo e(route('room-types.edit', $type)); ?>" class="btn-icon text-blue-500 hover:bg-blue-50">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </a>
                </div>
            </div>
            <div class="flex items-center justify-between mb-3">
                <div>
                    <p class="text-2xl font-bold text-hotel-700"><?php echo e(number_format($type->base_price, 0, ',', ' ')); ?></p>
                    <p class="text-xs text-gray-500">FCFA / nuit</p>
                </div>
                <div class="text-right">
                    <p class="text-2xl font-bold text-gray-700"><?php echo e($type->rooms_count); ?></p>
                    <p class="text-xs text-gray-500">chambre(s)</p>
                </div>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($type->amenities): ?>
            <div class="flex flex-wrap gap-1">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = array_slice($type->amenities, 0, 4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span class="px-2 py-0.5 bg-gray-100 text-gray-600 text-xs rounded"><?php echo e($a); ?></span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($type->amenities) > 4): ?>
                <span class="px-2 py-0.5 bg-gray-100 text-gray-400 text-xs rounded">+<?php echo e(count($type->amenities) - 4); ?></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-span-full empty-state">
            <p class="empty-title">Aucun type défini</p>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <div id="modal-create" class="modal-overlay hidden" x-data>
        <div class="modal-box">
            <h2 class="modal-title mb-4">Nouveau type de chambre</h2>
            <form action="<?php echo e(route('room-types.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="form-label">Nom *</label>
                        <input type="text" name="name" class="form-input" required placeholder="Suite Présidentielle">
                    </div>
                    <div>
                        <label class="form-label">Capacité *</label>
                        <input type="number" name="capacity" min="1" class="form-input" value="2">
                    </div>
                    <div>
                        <label class="form-label">Prix de base (FCFA) *</label>
                        <input type="number" name="base_price" min="0" class="form-input" required>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="form-label">Équipements <span class="text-gray-400">(séparés par virgule)</span></label>
                        <input type="text" name="amenities_str" class="form-input" placeholder="WiFi, TV, Climatisation, Minibar">
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="document.getElementById('modal-create').classList.add('hidden')" class="btn-secondary">Annuler</button>
                    <button type="submit" class="btn-primary">Créer</button>
                </div>
            </form>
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
<?php /**PATH D:\Projets\Norbert\Laravel\resources\views/rooms/types/index.blade.php ENDPATH**/ ?>