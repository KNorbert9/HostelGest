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
     <?php $__env->slot('title', null, []); ?> Paramètres <?php $__env->endSlot(); ?>

    <div class="page-header">
        <div>
            <h1 class="page-title">Paramètres</h1>
            <p class="page-subtitle">Configuration de l'hôtel</p>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
    <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-800 rounded-xl flex items-center gap-2">
        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <?php echo e(session('success')); ?>

    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <form action="<?php echo e(route('settings.update')); ?>" method="POST">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

        <div x-data="{tab: 'general'}" class="space-y-4">
            
            <div class="flex flex-wrap gap-2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['general'=>'Général','financial'=>'Financier','operations'=>'Opérations','notifications'=>'Notifications']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t=>$l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button type="button" @click="tab = '<?php echo e($t); ?>'"
                        :class="tab === '<?php echo e($t); ?>' ? 'bg-hotel-600 text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'"
                        class="px-4 py-2 rounded-xl text-sm font-medium transition-all">
                    <?php echo e($l); ?>

                </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            
            <div x-show="tab === 'general'" class="card">
                <h3 class="card-title mb-4">Informations générales</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="form-label">Nom de l'hôtel *</label>
                        <input type="text" name="hotel_name" value="<?php echo e($settings['hotel_name'] ?? ''); ?>" class="form-input">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="form-label">Adresse</label>
                        <input type="text" name="hotel_address" value="<?php echo e($settings['hotel_address'] ?? ''); ?>" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Téléphone</label>
                        <input type="tel" name="hotel_phone" value="<?php echo e($settings['hotel_phone'] ?? ''); ?>" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Email</label>
                        <input type="email" name="hotel_email" value="<?php echo e($settings['hotel_email'] ?? ''); ?>" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Site web</label>
                        <input type="url" name="hotel_website" value="<?php echo e($settings['hotel_website'] ?? ''); ?>" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Nombre d'étoiles</label>
                        <select name="hotel_stars" class="form-select">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 1; $i <= 5; $i++): ?>
                            <option value="<?php echo e($i); ?>" <?php echo e(($settings['hotel_stars'] ?? 3) == $i ? 'selected' : ''); ?>><?php echo e($i); ?> étoile(s)</option>
                            <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </select>
                    </div>
                </div>
            </div>

            
            <div x-show="tab === 'financial'" class="card">
                <h3 class="card-title mb-4">Paramètres financiers</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Devise</label>
                        <select name="currency" class="form-select">
                            <option value="XOF" <?php echo e(($settings['currency'] ?? 'XOF') === 'XOF' ? 'selected' : ''); ?>>XOF (FCFA)</option>
                            <option value="EUR" <?php echo e(($settings['currency'] ?? '') === 'EUR' ? 'selected' : ''); ?>>EUR (€)</option>
                            <option value="USD" <?php echo e(($settings['currency'] ?? '') === 'USD' ? 'selected' : ''); ?>>USD ($)</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Taux TVA (%)</label>
                        <input type="number" name="tax_rate" value="<?php echo e($settings['tax_rate'] ?? 18); ?>" min="0" max="100" step="0.1" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Acompte requis (%)</label>
                        <input type="number" name="deposit_percentage" value="<?php echo e($settings['deposit_percentage'] ?? 30); ?>" min="0" max="100" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Délai annulation (jours)</label>
                        <input type="number" name="cancellation_days" value="<?php echo e($settings['cancellation_days'] ?? 3); ?>" min="0" class="form-input">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="form-label">Préfixe numéro de facture</label>
                        <input type="text" name="invoice_prefix" value="<?php echo e($settings['invoice_prefix'] ?? 'FAC'); ?>" class="form-input" maxlength="5">
                    </div>
                </div>
            </div>

            
            <div x-show="tab === 'operations'" class="card">
                <h3 class="card-title mb-4">Opérations hôtelières</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Heure de check-in</label>
                        <input type="time" name="checkin_time" value="<?php echo e($settings['checkin_time'] ?? '14:00'); ?>" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Heure de check-out</label>
                        <input type="time" name="checkout_time" value="<?php echo e($settings['checkout_time'] ?? '12:00'); ?>" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Langues disponibles</label>
                        <div class="flex flex-wrap gap-2 mt-1">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['fr'=>'Français','en'=>'English','ar'=>'العربية']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v=>$l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="flex items-center gap-1.5 cursor-pointer">
                                <input type="checkbox" name="languages[]" value="<?php echo e($v); ?>"
                                       <?php echo e(in_array($v, $settings['languages'] ?? ['fr']) ? 'checked' : ''); ?>

                                       class="rounded border-gray-300 text-hotel-600">
                                <span class="text-sm"><?php echo e($l); ?></span>
                            </label>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Petit-déjeuner inclus par défaut</label>
                        <div class="flex items-center gap-2 mt-2">
                            <input type="checkbox" name="breakfast_included" value="1"
                                   <?php echo e(($settings['breakfast_included'] ?? false) ? 'checked' : ''); ?>

                                   class="rounded border-gray-300 text-hotel-600">
                            <span class="text-sm text-gray-600">Oui</span>
                        </div>
                    </div>
                </div>
            </div>

            
            <div x-show="tab === 'notifications'" class="card">
                <h3 class="card-title mb-4">Notifications</h3>
                <div class="space-y-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                        ['key'=>'notify_new_reservation','label'=>'Nouvelle réservation'],
                        ['key'=>'notify_checkin','label'=>'Arrivée client'],
                        ['key'=>'notify_checkout','label'=>'Départ client'],
                        ['key'=>'notify_low_stock','label'=>'Alerte stock bas'],
                        ['key'=>'notify_leave_request','label'=>'Demande de congé'],
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="flex items-center justify-between p-3 bg-gray-50 rounded-xl cursor-pointer hover:bg-gray-100">
                        <span class="text-sm font-medium text-gray-700"><?php echo e($notif['label']); ?></span>
                        <div class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="<?php echo e($notif['key']); ?>" value="1"
                                   <?php echo e(($settings[$notif['key']] ?? true) ? 'checked' : ''); ?>

                                   class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-hotel-600"></div>
                        </div>
                    </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="btn-primary px-8">Enregistrer les paramètres</button>
            </div>
        </div>
    </form>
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
<?php /**PATH D:\Projets\Norbert\Laravel\resources\views/settings/index.blade.php ENDPATH**/ ?>