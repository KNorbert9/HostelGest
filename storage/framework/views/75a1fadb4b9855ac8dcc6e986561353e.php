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
     <?php $__env->slot('title', null, []); ?> Personnel <?php $__env->endSlot(); ?>

    <div class="page-header">
        <div>
            <h1 class="page-title">Personnel</h1>
            <p class="page-subtitle">Gestion des employés</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="<?php echo e(route('staff.schedules.index')); ?>" class="btn-secondary">Planning</a>
            <a href="<?php echo e(route('staff.leaves.index')); ?>" class="btn-secondary">Congés</a>
            <a href="<?php echo e(route('staff.employees.create')); ?>" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Nouvel employé
            </a>
        </div>
    </div>

    
    <div class="flex flex-wrap gap-2 mb-4">
        <a href="<?php echo e(route('staff.employees.index')); ?>"
           class="px-3 py-1.5 rounded-lg text-sm font-medium <?php echo e(!request('department') ? 'bg-hotel-600 text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'); ?>">
            Tous (<?php echo e($totalCount); ?>)
        </a>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('staff.employees.index', ['department' => $dept->id])); ?>"
           class="px-3 py-1.5 rounded-lg text-sm font-medium <?php echo e(request('department') == $dept->id ? 'bg-hotel-600 text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'); ?>">
            <?php echo e($dept->name); ?> (<?php echo e($dept->active_employees_count); ?>)
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <div class="card mb-4">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request('department')): ?>
            <input type="hidden" name="department" value="<?php echo e(request('department')); ?>">
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <div class="flex-1 min-w-48">
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Nom, matricule, poste..." class="form-input py-2">
            </div>
            <select name="contract" class="form-select py-2 w-auto" onchange="this.form.submit()">
                <option value="">Tous contrats</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['cdi'=>'CDI','cdd'=>'CDD','temporary'=>'Intérim','intern'=>'Stagiaire']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v=>$l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($v); ?>" <?php echo e(request('contract') === $v ? 'selected' : ''); ?>><?php echo e($l); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </select>
            <select name="status" class="form-select py-2 w-auto" onchange="this.form.submit()">
                <option value="">Tous statuts</option>
                <option value="active" <?php echo e(request('status') === 'active' ? 'selected' : ''); ?>>Actifs</option>
                <option value="inactive" <?php echo e(request('status') === 'inactive' ? 'selected' : ''); ?>>Inactifs</option>
            </select>
            <button type="submit" class="btn-secondary">Rechercher</button>
        </form>
    </div>

    <div class="card">
        <div class="table-wrapper">
            <table class="data-table">
                <thead><tr>
                    <th>Employé</th><th>Matricule</th><th>Département</th><th>Poste</th><th>Contrat</th><th>Salaire</th><th>Statut</th><th>Actions</th>
                </tr></thead>
                <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-hotel-100 rounded-lg flex items-center justify-center text-hotel-700 font-bold text-sm flex-shrink-0">
                                <?php echo e(substr($emp->first_name, 0, 1)); ?><?php echo e(substr($emp->last_name, 0, 1)); ?>

                            </div>
                            <div>
                                <p class="font-semibold text-gray-800"><?php echo e($emp->full_name); ?></p>
                                <p class="text-xs text-gray-500">Dep. <?php echo e($emp->hire_date->format('d/m/Y')); ?></p>
                            </div>
                        </div>
                    </td>
                    <td class="font-mono text-sm text-hotel-700"><?php echo e($emp->employee_number); ?></td>
                    <td class="text-sm"><?php echo e($emp->department->name); ?></td>
                    <td class="text-sm text-gray-600"><?php echo e($emp->position); ?></td>
                    <td>
                        <span class="badge
                            <?php if($emp->contract_type==='cdi'): ?> badge-green
                            <?php elseif($emp->contract_type==='cdd'): ?> badge-blue
                            <?php else: ?> badge-gray <?php endif; ?>">
                            <?php echo e(strtoupper($emp->contract_type)); ?>

                        </span>
                    </td>
                    <td class="font-semibold text-sm"><?php echo e(number_format($emp->salary, 0, ',', ' ')); ?> FCFA</td>
                    <td>
                        <span class="badge <?php echo e($emp->status === 'active' ? 'badge-green' : 'badge-gray'); ?>">
                            <?php echo e($emp->status === 'active' ? 'Actif' : 'Inactif'); ?>

                        </span>
                    </td>
                    <td>
                        <div class="flex items-center gap-1">
                            <a href="<?php echo e(route('staff.employees.show', $emp)); ?>" class="btn-icon text-gray-500 hover:bg-gray-100">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            <a href="<?php echo e(route('staff.employees.edit', $emp)); ?>" class="btn-icon text-blue-500 hover:bg-blue-50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8" class="text-center py-10 text-gray-400">Aucun employé</td></tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4"><?php echo e($employees->links()); ?></div>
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
<?php /**PATH D:\Projets\Norbert\Laravel\resources\views/staff/employees/index.blade.php ENDPATH**/ ?>