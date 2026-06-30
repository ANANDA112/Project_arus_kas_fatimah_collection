<div>
    <div class="fc-card" style="margin-bottom:1.5rem;">
        <div class="fc-card-header">
            <h3><i class="fas fa-filter" style="margin-right:0.5rem;"></i> Filter Laporan</h3>
        </div>
        <div class="fc-card-body">
            <form wire:submit="filter" style="display:flex;flex-wrap:wrap;gap:1rem;align-items:flex-end;">
                <div style="flex:1;min-width:150px;">
                    <label style="display:block;font-size:0.75rem;font-weight:500;margin-bottom:0.3rem;color:var(--fc-brown);">Dari Tanggal</label>
                    <input type="date" class="fc-input" wire:model="dateFrom">
                </div>
                <div style="flex:1;min-width:150px;">
                    <label style="display:block;font-size:0.75rem;font-weight:500;margin-bottom:0.3rem;color:var(--fc-brown);">Sampai Tanggal</label>
                    <input type="date" class="fc-input" wire:model="dateTo">
                </div>
                <div style="flex:1;min-width:130px;">
                    <label style="display:block;font-size:0.75rem;font-weight:500;margin-bottom:0.3rem;color:var(--fc-brown);">Tipe</label>
                    <select class="fc-select" wire:model="typeFilter">
                        <option value="">Semua</option>
                        <option value="income">Pemasukan</option>
                        <option value="expense">Pengeluaran</option>
                    </select>
                </div>
                <div style="display:flex;gap:0.5rem;">
                    <button type="submit" class="fc-btn fc-btn-primary"><i class="fas fa-search"></i> Filter</button>
                    <button type="button" class="fc-btn fc-btn-outline" wire:click="export"><i class="fas fa-download"></i> Ekspor CSV</button>
                </div>
            </form>
        </div>
    </div>

    <div class="fc-stat-grid" style="grid-template-columns:repeat(3,1fr);">
        <div class="fc-stat-card">
            <div class="stat-icon" style="background:rgba(5,150,105,0.1);color:#059669;"><i class="fas fa-arrow-down"></i></div>
            <div class="stat-label">Total Pemasukan</div>
            <div class="stat-value" style="color:#059669;">Rp<?php echo e(number_format($totalIncome, 0, ',', '.')); ?></div>
        </div>
        <div class="fc-stat-card">
            <div class="stat-icon" style="background:rgba(220,38,38,0.1);color:#dc2626;"><i class="fas fa-arrow-up"></i></div>
            <div class="stat-label">Total Pengeluaran</div>
            <div class="stat-value" style="color:#dc2626;">Rp<?php echo e(number_format($totalExpense, 0, ',', '.')); ?></div>
        </div>
        <div class="fc-stat-card" style="background:linear-gradient(135deg,var(--fc-brown),var(--fc-brown-light));border-color:var(--fc-brown);">
            <div class="stat-icon" style="background:rgba(255,255,255,0.2);color:var(--fc-white);"><i class="fas fa-wallet"></i></div>
            <div class="stat-label" style="color:rgba(255,255,255,0.7);">Saldo Periode</div>
            <div class="stat-value" style="color:var(--fc-white);">Rp<?php echo e(number_format($balance, 0, ',', '.')); ?></div>
        </div>
    </div>

    <div class="fc-card">
        <div class="fc-card-header">
            <h3><i class="fas fa-list" style="margin-right:0.5rem;"></i> Detail Transaksi</h3>
            <span style="font-size:0.8rem;color:var(--fc-brown-light);"><?php echo e(count($transactions)); ?> transaksi</span>
        </div>
        <div class="fc-card-body" style="padding:0;overflow-x:auto;">
            <table class="fc-table">
                <thead>
                    <tr><th>Tanggal</th><th>Deskripsi</th><th>Tipe</th><th>Pemasukan</th><th>Pengeluaran</th><th>Metode</th><th>Referensi</th></tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($t->transaction_date->format('d/m/Y')); ?></td>
                            <td><?php echo e($t->description); ?></td>
                            <td><span class="fc-badge <?php echo e($t->type==='income'?'fc-badge-income':'fc-badge-expense'); ?>"><i class="fas <?php echo e($t->type==='income'?'fa-arrow-down':'fa-arrow-up'); ?>"></i><?php echo e($t->type==='income'?'Masuk':'Keluar'); ?></span></td>
                            <td class="amount-income"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($t->type==='income'): ?>Rp<?php echo e(number_format($t->amount,0,',','.')); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></td>
                            <td class="amount-expense"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($t->type==='expense'): ?>Rp<?php echo e(number_format($t->amount,0,',','.')); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></td>
                            <td><?php echo e($t->payment_method ?? '-'); ?></td>
                            <td style="font-size:0.75rem;"><?php echo e($t->reference_number ?? '-'); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="7" style="text-align:center;padding:2rem;color:var(--fc-brown-light);">Tidak ada transaksi.</td></tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\arus-kas-fatimah\arus-kas-fatimah\resources\views/livewire/cashflow/reports.blade.php ENDPATH**/ ?>