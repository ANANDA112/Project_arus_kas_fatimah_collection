<div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isEditing): ?>
        <div class="fc-card" style="margin-bottom:1.5rem;animation:fadeIn 0.3s ease;">
            <div class="fc-card-header">
                <h3><?php echo e($editId ? 'Edit Pengeluaran' : 'Tambah Pengeluaran Baru'); ?></h3>
                <button class="fc-btn fc-btn-outline fc-btn-sm" wire:click="cancel">
                    <i class="fas fa-times"></i> Batal
                </button>
            </div>
            <div class="fc-card-body">
                <form wire:submit="save" style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                    <div>
                        <label style="display:block;font-size:0.8rem;font-weight:500;margin-bottom:0.35rem;color:var(--fc-brown);">Jumlah (Rp) *</label>
                        <input type="number" class="fc-input" wire:model="amount" placeholder="Nominal" step="0.01" min="0">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color:#dc2626;font-size:0.75rem;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div>
                        <label style="display:block;font-size:0.8rem;font-weight:500;margin-bottom:0.35rem;color:var(--fc-brown);">Tanggal *</label>
                        <input type="date" class="fc-input" wire:model="transaction_date">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['transaction_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color:#dc2626;font-size:0.75rem;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div style="grid-column:span 2;">
                        <label style="display:block;font-size:0.8rem;font-weight:500;margin-bottom:0.35rem;color:var(--fc-brown);">Deskripsi *</label>
                        <input type="text" class="fc-input" wire:model="description" placeholder="Deskripsi pengeluaran">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color:#dc2626;font-size:0.75rem;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div>
                        <label style="display:block;font-size:0.8rem;font-weight:500;margin-bottom:0.35rem;color:var(--fc-brown);">Metode</label>
                        <select class="fc-select" wire:model="payment_method">
                            <option value="">-- Pilih --</option>
                            <option value="Tunai">Tunai</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Kartu Kredit">Kartu Kredit</option>
                        </select>
                    </div>
                    <div>
                        <label style="display:block;font-size:0.8rem;font-weight:500;margin-bottom:0.35rem;color:var(--fc-brown);">No. Referensi</label>
                        <input type="text" class="fc-input" wire:model="reference_number" placeholder="REF-001">
                    </div>
                    <div>
                        <label style="display:block;font-size:0.8rem;font-weight:500;margin-bottom:0.35rem;color:var(--fc-brown);">Catatan</label>
                        <input type="text" class="fc-input" wire:model="notes" placeholder="Catatan">
                    </div>
                    <div style="grid-column:span 2;display:flex;justify-content:flex-end;">
                        <button type="submit" class="fc-btn fc-btn-primary">
                            <i class="fas fa-save"></i> <?php echo e($editId ? 'Simpan' : 'Tambah'); ?>

                        </button>
                    </div>
                </form>
            </div>
        </div>
    <?php else: ?>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;flex-wrap:wrap;gap:0.75rem;">
            <div style="display:flex;align-items:center;gap:0.75rem;flex:1;">
                <i class="fas fa-search" style="color:var(--fc-brown-light);"></i>
                <input type="text" class="fc-input" style="max-width:300px;" wire:model.live="search" placeholder="Cari transaksi...">
            </div>
            <button class="fc-btn fc-btn-primary" wire:click="create">
                <i class="fas fa-plus"></i> Tambah Pengeluaran
            </button>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="fc-card">
        <div class="fc-card-header">
            <h3><i class="fas fa-arrow-up" style="margin-right:0.5rem;color:#dc2626;"></i> Daftar Pengeluaran</h3>
            <span style="font-size:0.8rem;color:var(--fc-brown-light);">
                Total: <strong style="color:#dc2626;">Rp<?php echo e(number_format($transactions->sum('amount'), 0, ',', '.')); ?></strong>
            </span>
        </div>
        <div class="fc-card-body" style="padding:0;">
            <table class="fc-table">
                <thead>
                    <tr><th>Tanggal</th><th>Deskripsi</th><th>Jumlah</th><th>Metode</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($t->transaction_date->format('d/m/Y')); ?></td>
                            <td><?php echo e($t->description); ?></td>
                            <td class="amount-expense">Rp<?php echo e(number_format($t->amount, 0, ',', '.')); ?></td>
                            <td><?php echo e($t->payment_method ?? '-'); ?></td>
                            <td class="action-cell">
                                <button class="fc-btn fc-btn-outline fc-btn-sm" wire:click="edit(<?php echo e($t->id); ?>)"><i class="fas fa-edit"></i></button>
                                <button class="fc-btn fc-btn-danger fc-btn-sm" wire:click="delete(<?php echo e($t->id); ?>)" onclick="return confirm('Hapus transaksi ini?')"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" style="text-align:center;padding:2rem;color:var(--fc-brown-light);">Belum ada data pengeluaran.</td></tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div style="margin-top:1rem;"><?php echo e($transactions->links()); ?></div>
</div>
<?php /**PATH C:\xampp\htdocs\arus-kas-fatimah\arus-kas-fatimah\resources\views/livewire/cashflow/expense.blade.php ENDPATH**/ ?>