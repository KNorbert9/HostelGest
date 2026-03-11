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
     <?php $__env->slot('title', null, []); ?> Nouvelle réservation <?php $__env->endSlot(); ?>

    <div class="page-header">
        <div>
            <h1 class="page-title">Nouvelle réservation</h1>
            <p class="page-subtitle">Créer une réservation</p>
        </div>
        <a href="<?php echo e(route('reservations.index')); ?>" class="btn-secondary">Retour</a>
    </div>

    <div class="max-w-3xl">
        <form action="<?php echo e(route('reservations.store')); ?>" method="POST" x-data="reservationForm()">
            <?php echo csrf_field(); ?>
            <div class="space-y-4">
                
                <div class="card">
                    <h3 class="card-title mb-4">Client</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="form-label">Client *</label>
                            <select name="client_id" class="form-select" required x-model="clientId">
                                <option value="">Sélectionner un client</option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($client->id); ?>"><?php echo e($client->full_name); ?> — <?php echo e($client->phone); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </select>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['client_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div>
                            <label class="form-label">Adultes *</label>
                            <input type="number" name="adults" value="<?php echo e(old('adults', 1)); ?>" min="1" class="form-input" required x-model="adults">
                        </div>
                        <div>
                            <label class="form-label">Enfants</label>
                            <input type="number" name="children" value="<?php echo e(old('children', 0)); ?>" min="0" class="form-input" x-model="children">
                        </div>
                    </div>
                </div>

                
                <div class="card">
                    <h3 class="card-title mb-4">Dates & Chambre</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Arrivée *</label>
                            <input type="date" name="check_in_date" value="<?php echo e(old('check_in_date', today()->format('Y-m-d'))); ?>"
                                   class="form-input" required x-model="checkIn" @change="fetchRooms()">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['check_in_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div>
                            <label class="form-label">Départ *</label>
                            <input type="date" name="check_out_date" value="<?php echo e(old('check_out_date', today()->addDay()->format('Y-m-d'))); ?>"
                                   class="form-input" required x-model="checkOut" @change="fetchRooms()">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['check_out_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="form-label">Chambre *</label>
                            <select name="room_id" class="form-select" required x-model="roomId">
                                <option value="">Sélectionner une chambre</option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $availableRooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($room->id); ?>">
                                    Ch. <?php echo e($room->number); ?> — <?php echo e($room->type->name); ?> — <?php echo e(number_format($room->price, 0, ',', ' ')); ?> FCFA/nuit
                                </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </select>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['room_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                    <div x-show="checkIn && checkOut && roomId" class="mt-4 p-3 bg-hotel-50 rounded-xl text-sm text-hotel-800">
                        <p>Durée: <strong x-text="nights + ' nuit(s)'"></strong></p>
                    </div>
                </div>

                
                <div class="card">
                    <h3 class="card-title mb-4">Options</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Source</label>
                            <select name="source" class="form-select">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['direct'=>'Direct','phone'=>'Téléphone','email'=>'Email','booking'=>'Booking.com','expedia'=>'Expedia','airbnb'=>'Airbnb','other'=>'Autre']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v=>$l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($v); ?>" <?php echo e(old('source','direct') === $v ? 'selected' : ''); ?>><?php echo e($l); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Remise (FCFA)</label>
                            <input type="number" name="discount_amount" value="<?php echo e(old('discount_amount', 0)); ?>" min="0" class="form-input">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="form-label">Remarques</label>
                            <textarea name="notes" rows="3" class="form-textarea" placeholder="Demandes spéciales, préférences..."><?php echo e(old('notes')); ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <a href="<?php echo e(route('reservations.index')); ?>" class="btn-secondary">Annuler</a>
                <button type="submit" class="btn-primary">Créer la réservation</button>
            </div>
        </form>
    </div>

    <?php $__env->startPush('scripts'); ?>
    <script>
    function reservationForm() {
        return {
            clientId: '', adults: 1, children: 0,
            checkIn: '<?php echo e(today()->format('Y-m-d')); ?>',
            checkOut: '<?php echo e(today()->addDay()->format('Y-m-d')); ?>',
            roomId: '',
            get nights() {
                if (!this.checkIn || !this.checkOut) return 0;
                const d = (new Date(this.checkOut) - new Date(this.checkIn)) / 86400000;
                return d > 0 ? d : 0;
            },
            fetchRooms() { /* Livewire handles this in production */ }
        }
    }
    </script>
    <?php $__env->stopPush(); ?>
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
<?php /**PATH D:\Projets\Norbert\Laravel\resources\views/reservations/create.blade.php ENDPATH**/ ?>