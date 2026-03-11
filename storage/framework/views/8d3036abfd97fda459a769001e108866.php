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
     <?php $__env->slot('title', null, []); ?> <?php echo e($employee->full_name); ?> <?php $__env->endSlot(); ?>

    <div class="page-header">
        <div>
            <h1 class="page-title"><?php echo e($employee->full_name); ?></h1>
            <p class="page-subtitle"><?php echo e($employee->employee_number); ?> · <?php echo e($employee->position); ?></p>
        </div>
        <div class="flex gap-3">
            <a href="<?php echo e(route('staff.employees.edit', $employee)); ?>" class="btn-secondary">Modifier</a>
            <a href="<?php echo e(route('staff.employees.index')); ?>" class="btn-ghost">Retour</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="space-y-4">
            <div class="card text-center">
                <div class="w-20 h-20 bg-hotel-100 rounded-2xl flex items-center justify-center text-hotel-700 font-bold text-3xl mx-auto mb-3">
                    <?php echo e(substr($employee->first_name,0,1)); ?><?php echo e(substr($employee->last_name,0,1)); ?>

                </div>
                <h2 class="font-bold text-xl text-gray-800"><?php echo e($employee->full_name); ?></h2>
                <p class="text-sm text-gray-500"><?php echo e($employee->position); ?></p>
                <p class="text-xs text-gray-400 mb-3"><?php echo e($employee->department->name); ?></p>
                <span class="badge <?php echo e($employee->status === 'active' ? 'badge-green' : 'badge-gray'); ?>">
                    <?php echo e($employee->status === 'active' ? 'Actif' : 'Inactif'); ?>

                </span>
            </div>
            <div class="card">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Informations</h3>
                <dl class="space-y-2 text-sm">
                    <div><dt class="text-xs text-gray-500">Matricule</dt><dd class="font-mono font-bold text-hotel-700"><?php echo e($employee->employee_number); ?></dd></div>
                    <div><dt class="text-xs text-gray-500">Contrat</dt><dd class="font-semibold"><?php echo e($employee->contract_label); ?></dd></div>
                    <div><dt class="text-xs text-gray-500">Salaire</dt><dd class="font-semibold"><?php echo e(number_format($employee->salary, 0, ',', ' ')); ?> FCFA</dd></div>
                    <div><dt class="text-xs text-gray-500">Embauché le</dt><dd><?php echo e($employee->hire_date->format('d/m/Y')); ?></dd></div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($employee->phone): ?><div><dt class="text-xs text-gray-500">Téléphone</dt><dd><?php echo e($employee->phone); ?></dd></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($employee->email): ?><div><dt class="text-xs text-gray-500">Email</dt><dd><?php echo e($employee->email); ?></dd></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </dl>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-4">
            
            <div class="card">
                <div class="card-header mb-3">
                    <h3 class="card-title">Congés</h3>
                    <a href="<?php echo e(route('staff.leaves.create')); ?>?employee_id=<?php echo e($employee->id); ?>" class="btn-primary btn-sm">+ Demande</a>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $employee->leaveRequests()->latest()->take(5)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $leave): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl mb-2">
                    <div>
                        <p class="text-sm font-medium"><?php echo e($leave->type_label); ?></p>
                        <p class="text-xs text-gray-500"><?php echo e($leave->start_date->format('d/m/Y')); ?> → <?php echo e($leave->end_date->format('d/m/Y')); ?> (<?php echo e($leave->days); ?>j)</p>
                    </div>
                    <span class="badge
                        <?php if($leave->status==='approved'): ?> badge-green
                        <?php elseif($leave->status==='rejected'): ?> badge-red
                        <?php else: ?> badge-yellow <?php endif; ?>">
                        <?php echo e(['pending'=>'En attente','approved'=>'Approuvé','rejected'=>'Refusé','cancelled'=>'Annulé'][$leave->status]); ?>

                    </span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-gray-400 text-sm py-4 text-center">Aucun congé</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            
            <div class="card">
                <h3 class="card-title mb-3">Planning de la semaine</h3>
                <?php $schedules = $employee->schedules()->whereBetween('work_date', [now()->startOfWeek(), now()->endOfWeek()])->get()->keyBy(fn($s) => $s->work_date->format('Y-m-d')); ?>
                <div class="grid grid-cols-7 gap-1 text-center text-xs">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 0; $i < 7; $i++): ?>
                    <?php $day = now()->startOfWeek()->addDays($i); ?>
                    <div class="p-2 rounded-lg <?php echo e($day->isToday() ? 'bg-hotel-100 text-hotel-800 font-bold' : 'bg-gray-50 text-gray-600'); ?>">
                        <p class="font-semibold"><?php echo e($day->locale('fr')->isoFormat('ddd')); ?></p>
                        <p class="text-gray-400"><?php echo e($day->format('d')); ?></p>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($schedules[$day->format('Y-m-d')])): ?>
                        <?php $s = $schedules[$day->format('Y-m-d')]; ?>
                        <p class="text-green-700 font-medium mt-1"><?php echo e($s->start_time->format('H:i')); ?></p>
                        <p class="text-gray-400"><?php echo e($s->end_time->format('H:i')); ?></p>
                        <?php else: ?>
                        <p class="text-gray-300 mt-1">—</p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
<?php /**PATH D:\Projets\Norbert\Laravel\resources\views/staff/employees/show.blade.php ENDPATH**/ ?>