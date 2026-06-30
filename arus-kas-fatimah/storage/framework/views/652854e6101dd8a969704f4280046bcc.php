<div class="fc-card" style="margin-bottom:1.5rem;">
    <div class="fc-card-header">
        <h3><i class="fas fa-bolt" style="margin-right:0.5rem;"></i> Transaksi Cepat</h3>
        <div style="display:flex;gap:0.35rem;">
            <button class="fc-btn fc-btn-sm <?php echo e($quickType==='income' ? 'fc-btn-active' : 'fc-btn-outline'); ?>" wire:click="$set('quickType','income')" style="font-size:0.7rem;padding:0.3rem 0.65rem;">
                <i class="fas fa-arrow-down"></i> Pemasukan
            </button>
            <button class="fc-btn fc-btn-sm <?php echo e($quickType==='expense' ? 'fc-btn-active' : 'fc-btn-outline'); ?>" wire:click="$set('quickType','expense')" style="font-size:0.7rem;padding:0.3rem 0.65rem;">
                <i class="fas fa-arrow-up"></i> Pengeluaran
            </button>
        </div>
    </div>
    <div class="fc-card-body">
        <form wire:submit="quickSave" style="display:flex;flex-wrap:wrap;gap:0.75rem;align-items:flex-end;">
            <div style="flex:2;min-width:160px;">
                <label style="display:block;font-size:0.7rem;font-weight:500;margin-bottom:0.25rem;color:var(--fc-brown-light);">Jumlah (Rp)</label>
                <input type="number" class="fc-input" wire:model="quickAmount" placeholder="Nominal" step="0.01" min="0" style="padding:0.5rem 0.75rem;font-size:0.85rem;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['quickAmount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color:#dc2626;font-size:0.7rem;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <div style="flex:3;min-width:200px;">
                <label style="display:block;font-size:0.7rem;font-weight:500;margin-bottom:0.25rem;color:var(--fc-brown-light);">Deskripsi</label>
                <input type="text" class="fc-input" wire:model="quickDescription" placeholder="Deskripsi transaksi" style="padding:0.5rem 0.75rem;font-size:0.85rem;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['quickDescription'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color:#dc2626;font-size:0.7rem;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <div>
                <button type="submit" class="fc-btn fc-btn-primary" style="padding:0.5rem 1.25rem;">
                    <i class="fas fa-plus"></i> Tambah
                </button>
            </div>
        </form>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\arus-kas-fatimah\arus-kas-fatimah\resources\views/livewire/cashflow/_quick-form.blade.php ENDPATH**/ ?>