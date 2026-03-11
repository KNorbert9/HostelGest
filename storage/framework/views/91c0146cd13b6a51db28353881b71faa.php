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
     <?php $__env->slot('title', null, []); ?> Facturation <?php $__env->endSlot(); ?>

    <div class="page-header">
        <div>
            <h1 class="page-title">Facturation</h1>
            <p class="page-subtitle">Factures et paiements</p>
        </div>
    </div>

    
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
            ['label'=>'Payées',     'value'=>$stats['paid'],     'bg'=>'bg-green-500'],
            ['label'=>'Partielles', 'value'=>$stats['partial'],  'bg'=>'bg-yellow-500'],
            ['label'=>'En attente', 'value'=>$stats['unpaid'],   'bg'=>'bg-red-500'],
            ['label'=>'Ce mois',    'value'=>number_format($stats['month_revenue'],0,',',' ').' FCFA','bg'=>'bg-hotel-600'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card p-4">
            <div class="flex items-center gap-3">
                <div class="w-3 h-3 rounded-full <?php echo e($s['bg']); ?>"></div>
                <div>
                    <p class="text-sm font-bold text-gray-800"><?php echo e($s['value']); ?></p>
                    <p class="text-xs text-gray-500"><?php echo e($s['label']); ?></p>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <div class="card mb-4">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <div class="flex-1 min-w-48">
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="N° facture, client..." class="form-input py-2">
            </div>
            <select name="status" class="form-select py-2 w-auto" onchange="this.form.submit()">
                <option value="">Tous statuts</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['draft'=>'Brouillon','issued'=>'Émise','paid'=>'Payée','partial'=>'Partielle','cancelled'=>'Annulée']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v=>$l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($v); ?>" <?php echo e(request('status') === $v ? 'selected' : ''); ?>><?php echo e($l); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </select>
            <input type="month" name="month" value="<?php echo e(request('month')); ?>" class="form-input py-2 w-auto" onchange="this.form.submit()">
            <button type="submit" class="btn-secondary">Filtrer</button>
        </form>
    </div>

    <div class="card">
        <div class="table-wrapper">
            <table class="data-table">
                <thead><tr>
                    <th>N° Facture</th>
                    <th>Client</th>
                    <th>Réservation</th>
                    <th>Date</th>
                    <th>Montant</th>
                    <th>Payé</th>
                    <th>Reste</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr></thead>
                <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="font-mono font-semibold text-hotel-700"><?php echo e($invoice->invoice_number); ?></td>
                    <td class="text-sm font-medium"><?php echo e($invoice->client->full_name); ?></td>
                    <td class="font-mono text-xs text-gray-500"><?php echo e($invoice->reservation?->reservation_number ?? '—'); ?></td>
                    <td class="text-sm"><?php echo e($invoice->created_at->format('d/m/Y')); ?></td>
                    <td class="font-semibold text-sm"><?php echo e(number_format($invoice->total_amount, 0, ',', ' ')); ?></td>
                    <td class="text-sm text-green-700 font-medium"><?php echo e(number_format($invoice->paid_amount, 0, ',', ' ')); ?></td>
                    <td class="text-sm <?php echo e($invoice->balance_due > 0 ? 'text-red-600 font-bold' : 'text-gray-400'); ?>">
                        <?php echo e(number_format($invoice->balance_due, 0, ',', ' ')); ?>

                    </td>
                    <td>
                        <span class="badge
                            <?php if($invoice->status==='paid'): ?> badge-green
                            <?php elseif($invoice->status==='partial'): ?> badge-yellow
                            <?php elseif($invoice->status==='draft'): ?> badge-gray
                            <?php elseif($invoice->status==='cancelled'): ?> badge-red
                            <?php else: ?> badge-blue <?php endif; ?>">
                            <?php echo e($invoice->status_label); ?>

                        </span>
                    </td>
                    <td>
                        <div class="flex items-center gap-1">
                            <a href="<?php echo e(route('invoices.show', $invoice)); ?>" class="btn-icon text-gray-500 hover:bg-gray-100" title="Voir">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            <a href="<?php echo e(route('invoices.pdf', $invoice)); ?>" class="btn-icon text-red-500 hover:bg-red-50" title="PDF" target="_blank">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="9" class="text-center py-10 text-gray-400">Aucune facture</td></tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4"><?php echo e($invoices->links()); ?></div>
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
<?php /**PATH D:\Projets\Norbert\Laravel\resources\views/invoices/index.blade.php ENDPATH**/ ?>