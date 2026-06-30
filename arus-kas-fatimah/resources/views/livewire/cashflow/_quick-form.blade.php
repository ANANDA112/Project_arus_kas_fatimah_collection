<div class="fc-card" style="margin-bottom:1.5rem;">
    <div class="fc-card-header">
        <h3><i class="fas fa-bolt" style="margin-right:0.5rem;"></i> Transaksi Cepat</h3>
        <div style="display:flex;gap:0.35rem;">
            <button class="fc-btn fc-btn-sm {{ $quickType==='income' ? 'fc-btn-active' : 'fc-btn-outline' }}" wire:click="$set('quickType','income')" style="font-size:0.7rem;padding:0.3rem 0.65rem;">
                <i class="fas fa-arrow-down"></i> Pemasukan
            </button>
            <button class="fc-btn fc-btn-sm {{ $quickType==='expense' ? 'fc-btn-active' : 'fc-btn-outline' }}" wire:click="$set('quickType','expense')" style="font-size:0.7rem;padding:0.3rem 0.65rem;">
                <i class="fas fa-arrow-up"></i> Pengeluaran
            </button>
        </div>
    </div>
    <div class="fc-card-body">
        <form wire:submit="quickSave" style="display:flex;flex-wrap:wrap;gap:0.75rem;align-items:flex-end;">
            <div style="flex:2;min-width:160px;">
                <label style="display:block;font-size:0.7rem;font-weight:500;margin-bottom:0.25rem;color:var(--fc-brown-light);">Jumlah (Rp)</label>
                <input type="number" class="fc-input" wire:model="quickAmount" placeholder="Nominal" step="0.01" min="0" style="padding:0.5rem 0.75rem;font-size:0.85rem;">
                @error('quickAmount') <span style="color:#dc2626;font-size:0.7rem;">{{ $message }}</span> @enderror
            </div>
            <div style="flex:3;min-width:200px;">
                <label style="display:block;font-size:0.7rem;font-weight:500;margin-bottom:0.25rem;color:var(--fc-brown-light);">Deskripsi</label>
                <input type="text" class="fc-input" wire:model="quickDescription" placeholder="Deskripsi transaksi" style="padding:0.5rem 0.75rem;font-size:0.85rem;">
                @error('quickDescription') <span style="color:#dc2626;font-size:0.7rem;">{{ $message }}</span> @enderror
            </div>
            <div>
                <button type="submit" class="fc-btn fc-btn-primary" style="padding:0.5rem 1.25rem;">
                    <i class="fas fa-plus"></i> Tambah
                </button>
            </div>
        </form>
    </div>
</div>
