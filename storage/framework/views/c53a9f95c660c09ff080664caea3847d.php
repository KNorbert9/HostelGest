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
     <?php $__env->slot('title', null, []); ?> Clients <?php $__env->endSlot(); ?>

    <div class="page-header">
        <div>
            <h1 class="page-title">Clients</h1>
            <p class="page-subtitle">Base clients de l'hôtel</p>
        </div>
        <a href="<?php echo e(route('clients.create')); ?>" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouveau client
        </a>
    </div>

    
    <div class="card mb-4">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <div class="flex-1 min-w-48">
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Nom, téléphone, email..." class="form-input py-2">
            </div>
            <select name="type" class="form-select py-2 w-auto" onchange="this.form.submit()">
                <option value="">Tous types</option>
                <option value="individual" <?php echo e(request('type') === 'individual' ? 'selected' : ''); ?>>Particulier</option>
                <option value="corporate" <?php echo e(request('type') === 'corporate' ? 'selected' : ''); ?>>Entreprise</option>
            </select>
            <select name="status" class="form-select py-2 w-auto" onchange="this.form.submit()">
                <option value="">Tous statuts</option>
                <option value="active" <?php echo e(request('status') === 'active' ? 'selected' : ''); ?>>Actif</option>
                <option value="vip" <?php echo e(request('status') === 'vip' ? 'selected' : ''); ?>>VIP</option>
                <option value="blacklisted" <?php echo e(request('status') === 'blacklisted' ? 'selected' : ''); ?>>Liste noire</option>
            </select>
            <button type="submit" class="btn-secondary">Rechercher</button>
        </form>
    </div>

    <div class="card">
        <div class="table-wrapper">
            <table class="data-table">
                <thead><tr>
                    <th>Client</th>
                    <th>Contact</th>
                    <th>Type</th>
                    <th>Séjours</th>
                    <th>Total dépenses</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr></thead>
                <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-hotel-100 rounded-lg flex items-center justify-center text-hotel-700 font-bold text-sm flex-shrink-0">
                                <?php echo e($client->initials); ?>

                            </div>
                            <div>
                                <p class="font-semibold text-gray-800"><?php echo e($client->full_name); ?></p>
                                <p class="text-xs text-gray-500"><?php echo e($client->nationality ?? ''); ?></p>
                            </div>
                        </div>
                    </td>
                    <td>
                        <p class="text-sm"><?php echo e($client->phone); ?></p>
                        <p class="text-xs text-gray-500"><?php echo e($client->email ?? '—'); ?></p>
                    </td>
                    <td>
                        <span class="badge <?php echo e($client->type === 'corporate' ? 'badge-blue' : 'badge-gray'); ?>">
                            <?php echo e($client->type === 'corporate' ? 'Entreprise' : 'Particulier'); ?>

                        </span>
                    </td>
                    <td class="text-center font-semibold"><?php echo e($client->stays_count); ?></td>
                    <td class="font-semibold text-sm"><?php echo e(number_format($client->total_spent, 0, ',', ' ')); ?> FCFA</td>
                    <td>
                        <span class="badge
                            <?php if($client->status==='vip'): ?> badge-gold
                            <?php elseif($client->status==='active'): ?> badge-green
                            <?php else: ?> badge-red <?php endif; ?>">
                            <?php echo e($client->status === 'vip' ? 'VIP' : ($client->status === 'active' ? 'Actif' : 'Blacklisté')); ?>

                        </span>
                    </td>
                    <td>
                        <div class="flex items-center gap-1">
                            <a href="<?php echo e(route('clients.show', $client)); ?>" class="btn-icon text-gray-500 hover:bg-gray-100">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            <a href="<?php echo e(route('clients.edit', $client)); ?>" class="btn-icon text-blue-500 hover:bg-blue-50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-center py-10 text-gray-400">Aucun client</td></tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4"><?php echo e($clients->links()); ?></div>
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
<?php /**PATH D:\Projets\Norbert\Laravel\resources\views/clients/index.blade.php ENDPATH**/ ?>