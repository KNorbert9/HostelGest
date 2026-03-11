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
     <?php $__env->slot('title', null, []); ?> Alertes stock <?php $__env->endSlot(); ?>

    <div class="page-header">
        <div>
            <h1 class="page-title">Alertes stock</h1>
            <p class="page-subtitle">Articles à réapprovisionner</p>
        </div>
        <a href="<?php echo e(route('stock.index')); ?>" class="btn-secondary">Retour au stock</a>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($outOfStock->count()): ?>
    <div class="mb-6">
        <h2 class="text-base font-bold text-red-700 mb-3 flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-red-600 animate-pulse"></span>
            Rupture de stock (<?php echo e($outOfStock->count()); ?>)
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $outOfStock; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card border-l-4 border-l-red-500">
                <div class="flex items-start justify-between mb-2">
                    <div>
                        <p class="font-semibold text-gray-800"><?php echo e($item->name); ?></p>
                        <p class="text-xs text-gray-500"><?php echo e($item->category->name); ?></p>
                    </div>
                    <span class="badge badge-red">Rupture</span>
                </div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xl font-bold text-red-600">0 <?php echo e($item->unit); ?></p>
                        <p class="text-xs text-gray-500">Min: <?php echo e($item->minimum_stock); ?></p>
                    </div>
                    <a href="<?php echo e(route('stock.show', $item)); ?>" class="btn-danger btn-sm">Commander</a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lowStock->count()): ?>
    <div>
        <h2 class="text-base font-bold text-yellow-700 mb-3 flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-yellow-500"></span>
            Stock bas (<?php echo e($lowStock->count()); ?>)
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $lowStock; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card border-l-4 border-l-yellow-400">
                <div class="flex items-start justify-between mb-2">
                    <div>
                        <p class="font-semibold text-gray-800"><?php echo e($item->name); ?></p>
                        <p class="text-xs text-gray-500"><?php echo e($item->category->name); ?></p>
                    </div>
                    <span class="badge badge-yellow">Stock bas</span>
                </div>
                <div class="stock-bar-wrapper mb-2">
                    <div class="stock-bar bg-yellow-500" style="width: <?php echo e(min($item->stock_percent, 100)); ?>%"></div>
                </div>
                <div class="flex items-center justify-between">
                    <p class="text-sm"><?php echo e($item->current_stock); ?>/<?php echo e($item->minimum_stock); ?> <?php echo e($item->unit); ?></p>
                    <a href="<?php echo e(route('stock.show', $item)); ?>" class="btn-warning btn-sm">Voir</a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($outOfStock->count() === 0 && $lowStock->count() === 0): ?>
    <div class="empty-state py-20">
        <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <p class="empty-title text-green-700">Tous les stocks sont suffisants</p>
        <p class="empty-subtitle">Aucune alerte en ce moment</p>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
<?php /**PATH D:\Projets\Norbert\Laravel\resources\views/stock/alerts.blade.php ENDPATH**/ ?>