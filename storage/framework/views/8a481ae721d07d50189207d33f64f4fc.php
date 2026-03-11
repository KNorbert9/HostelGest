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
     <?php $__env->slot('title', null, []); ?> Réservation <?php echo e($reservation->reservation_number); ?> <?php $__env->endSlot(); ?>

    <div class="page-header">
        <div>
            <h1 class="page-title"><?php echo e($reservation->reservation_number); ?></h1>
            <p class="page-subtitle"><?php echo e($reservation->client->full_name); ?> · Ch. <?php echo e($reservation->room->number); ?></p>
        </div>
        <div class="flex items-center gap-3">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($reservation->status === 'confirmed'): ?>
            <form action="<?php echo e(route('reservations.checkin', $reservation)); ?>" method="POST" class="inline">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <button type="submit" class="btn-success">Check-in</button>
            </form>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($reservation->status === 'checked_in'): ?>
            <a href="<?php echo e(route('reservations.checkout', $reservation)); ?>" class="btn-primary">Check-out</a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($reservation->status, ['pending','confirmed'])): ?>
            <form action="<?php echo e(route('reservations.cancel', $reservation)); ?>" method="POST" class="inline"
                  onsubmit="return confirm('Annuler cette réservation ?')">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <button type="submit" class="btn-danger">Annuler</button>
            </form>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <a href="<?php echo e(route('reservations.index')); ?>" class="btn-ghost">Retour</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 space-y-6">
            <div class="card">
                <h3 class="card-title mb-4">Détails de la réservation</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Statut</p>
                        <span class="badge badge-lg
                            <?php if($reservation->status==='pending'): ?> badge-yellow
                            <?php elseif($reservation->status==='confirmed'): ?> badge-blue
                            <?php elseif($reservation->status==='checked_in'): ?> badge-green
                            <?php elseif($reservation->status==='checked_out'): ?> badge-gray
                            <?php elseif($reservation->status==='cancelled'): ?> badge-red
                            <?php else: ?> badge-gray <?php endif; ?> mt-1">
                            <?php echo e($reservation->status_label); ?>

                        </span>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Source</p>
                        <p class="font-semibold capitalize mt-1"><?php echo e($reservation->source ?? 'Direct'); ?></p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Arrivée prévue</p>
                        <p class="font-semibold mt-1"><?php echo e($reservation->check_in_date->format('d/m/Y')); ?></p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Départ prévu</p>
                        <p class="font-semibold mt-1"><?php echo e($reservation->check_out_date->format('d/m/Y')); ?></p>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($reservation->actual_check_in): ?>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Arrivée réelle</p>
                        <p class="font-semibold mt-1 text-green-700"><?php echo e($reservation->actual_check_in->format('d/m/Y H:i')); ?></p>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($reservation->actual_check_out): ?>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Départ réel</p>
                        <p class="font-semibold mt-1 text-blue-700"><?php echo e($reservation->actual_check_out->format('d/m/Y H:i')); ?></p>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Durée</p>
                        <p class="font-semibold mt-1"><?php echo e($reservation->total_nights); ?> nuit(s)</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Occupants</p>
                        <p class="font-semibold mt-1"><?php echo e($reservation->adults); ?> adulte(s), <?php echo e($reservation->children); ?> enfant(s)</p>
                    </div>
                </div>
            </div>

            
            <div class="card">
                <h3 class="card-title mb-3">Chambre</h3>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-hotel-700"><?php echo e($reservation->room->number); ?></p>
                        <p class="text-sm text-gray-500"><?php echo e($reservation->room->type->name); ?> · Étage <?php echo e($reservation->room->floor); ?></p>
                    </div>
                    <a href="<?php echo e(route('rooms.show', $reservation->room)); ?>" class="btn-secondary btn-sm">Voir chambre</a>
                </div>
            </div>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($reservation->invoices->count()): ?>
            <div class="card">
                <div class="card-header mb-3">
                    <h3 class="card-title">Factures</h3>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $reservation->invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                    <div>
                        <p class="font-semibold"><?php echo e($invoice->invoice_number); ?></p>
                        <p class="text-sm text-gray-500"><?php echo e(number_format($invoice->total_amount, 0, ',', ' ')); ?> FCFA</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="badge
                            <?php if($invoice->status==='paid'): ?> badge-green
                            <?php elseif($invoice->status==='partial'): ?> badge-yellow
                            <?php else: ?> badge-red <?php endif; ?>">
                            <?php echo e($invoice->status_label); ?>

                        </span>
                        <a href="<?php echo e(route('invoices.show', $invoice)); ?>" class="btn-secondary btn-sm">Voir</a>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <div class="space-y-4">
            <div class="card">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Client</h3>
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-12 h-12 bg-hotel-100 rounded-xl flex items-center justify-center text-hotel-700 font-bold text-lg">
                        <?php echo e($reservation->client->initials); ?>

                    </div>
                    <div>
                        <p class="font-semibold text-gray-800"><?php echo e($reservation->client->full_name); ?></p>
                        <p class="text-sm text-gray-500"><?php echo e($reservation->client->nationality ?? ''); ?></p>
                    </div>
                </div>
                <div class="space-y-1 text-sm text-gray-600">
                    <p>📞 <?php echo e($reservation->client->phone); ?></p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($reservation->client->email): ?>
                    <p>✉️ <?php echo e($reservation->client->email); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <a href="<?php echo e(route('clients.show', $reservation->client)); ?>" class="btn-secondary btn-sm w-full mt-3 justify-center">
                    Voir le profil
                </a>
            </div>

            <div class="card">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Montant</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Chambre (<?php echo e($reservation->total_nights); ?>n × <?php echo e(number_format($reservation->room_price_per_night, 0, ',', ' ')); ?>)</span>
                        <span class="font-medium"><?php echo e(number_format($reservation->subtotal, 0, ',', ' ')); ?></span>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($reservation->discount_amount > 0): ?>
                    <div class="flex justify-between text-green-600">
                        <span>Remise</span>
                        <span>-<?php echo e(number_format($reservation->discount_amount, 0, ',', ' ')); ?></span>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div class="flex justify-between text-gray-500">
                        <span>TVA (18%)</span>
                        <span><?php echo e(number_format($reservation->tax_amount, 0, ',', ' ')); ?></span>
                    </div>
                    <div class="flex justify-between font-bold text-gray-900 border-t pt-2">
                        <span>Total</span>
                        <span><?php echo e(number_format($reservation->total_amount, 0, ',', ' ')); ?> FCFA</span>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($reservation->deposit_amount > 0): ?>
                    <div class="flex justify-between text-hotel-600">
                        <span>Acompte versé</span>
                        <span><?php echo e(number_format($reservation->deposit_amount, 0, ',', ' ')); ?> FCFA</span>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
<?php /**PATH D:\Projets\Norbert\Laravel\resources\views/reservations/show.blade.php ENDPATH**/ ?>