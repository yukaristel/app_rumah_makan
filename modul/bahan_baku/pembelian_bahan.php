<?php
/**
 * ============================================
 * FORM PEMBELIAN BAHAN BAKU
 * ============================================
 */

// Ambil daftar bahan untuk dropdown
$query_bahan = "SELECT * FROM bahan_baku ORDER BY nama_bahan ASC";
$list_bahan = fetchAll($query_bahan);
?>

<!-- Page Header -->
<div class="flex-between" style="margin-bottom: 20px;">
    <div>
        <h2 style="margin-bottom: 5px;">Pembelian Bahan Baku</h2>
        <p style="color: #6b7280;">Input pembelian bahan baru</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="index.php?page=history_pembelian" class="btn btn-secondary">
            <i class="fas fa-history"></i> History Pembelian
        </a>
        <a href="index.php?page=list_bahan" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <i class="fas fa-shopping-cart"></i> Form Pembelian Bahan
    </div>
    <div class="card-body">
        <form action="config/pembelian_proses.php?action=create" method="POST" id="formPembelian">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <!-- Pilih Bahan -->
                <div class="form-group">
                    <label class="form-label required">Pilih Bahan</label>
                    <select name="bahan_id" id="bahan_id" class="form-control" required onchange="updateBahanInfo()">
                        <option value="">-- Pilih Bahan --</option>
                        <?php foreach ($list_bahan as $bahan): ?>
                        <option value="<?php echo $bahan['id']; ?>" 
                                data-satuan="<?php echo $bahan['satuan']; ?>"
                                data-harga="<?php echo $bahan['harga_beli_per_satuan']; ?>"
                                data-stok="<?php echo $bahan['stok_tersedia']; ?>">
                            <?php echo htmlspecialchars($bahan['nama_bahan']); ?> 
                            (<?php echo $bahan['kode_bahan']; ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <!-- Tanggal Beli -->
                <div class="form-group">
                    <label class="form-label required">Tanggal Pembelian</label>
                    <input 
                        type="date" 
                        name="tanggal_beli" 
                        class="form-control" 
                        value="<?php echo date('Y-m-d'); ?>"
                        required
                    >
                </div>
                
                <!-- Jumlah Beli -->
                <div class="form-group">
                    <label class="form-label required">Jumlah Beli</label>
                    <div style="display: flex; gap: 10px;">
                        <input 
                            type="number" 
                            name="jumlah_beli" 
                            id="jumlah_beli"
                            class="form-control" 
                            placeholder="0" 
                            step="0.01"
                            min="0.01"
                            required
                            oninput="hitungTotal()"
                            style="flex: 1;"
                        >
                        <input 
                            type="text" 
                            id="satuan_display"
                            class="form-control" 
                            readonly
                            style="width: 80px; background-color: var(--light-color);"
                            placeholder="satuan"
                        >
                    </div>
                </div>
                
                <!-- Harga Beli Per Satuan -->
                <div class="form-group">
                    <label class="form-label required">Harga Beli Per Satuan</label>
                    <input 
                        type="number" 
                        name="harga_beli_satuan" 
                        id="harga_beli_satuan"
                        class="form-control" 
                        placeholder="0" 
                        step="0.01"
                        min="0"
                        required
                        oninput="hitungTotal()"
                    >
                    <small style="color: #6b7280;">Bisa berbeda dari harga sebelumnya</small>
                </div>
                
                <!-- Supplier -->
                <div class="form-group">
                    <label class="form-label">Supplier / Toko</label>
                    <input 
                        type="text" 
                        name="supplier" 
                        class="form-control" 
                        placeholder="Nama supplier (opsional)"
                    >
                </div>
                
                <!-- Total Harga (Auto Calculate) -->
                <div class="form-group">
                    <label class="form-label">Total Harga</label>
                    <input 
                        type="text" 
                        id="total_harga_display"
                        class="form-control" 
                        readonly
                        style="background-color: var(--light-color); font-weight: bold; font-size: 16px; color: var(--primary-color);"
                        value="Rp 0"
                    >
                    <input type="hidden" name="total_harga" id="total_harga" value="0">
                </div>
            </div>
            
            <!-- Info Stok Saat Ini -->
            <div id="info_stok" style="display: none; margin: 20px 0; padding: 15px; background-color: var(--light-color); border-radius: 6px;">
                <div style="font-size: 13px;">
                    <div style="margin-bottom: 8px;">
                        <strong>Informasi Bahan:</strong>
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px;">
                        <div>
                            <div style="color: #6b7280; font-size: 12px;">Stok Saat Ini</div>
                            <div style="font-weight: bold; color: var(--primary-color);" id="stok_sekarang">-</div>
                        </div>
                        <div>
                            <div style="color: #6b7280; font-size: 12px;">Jumlah Pembelian</div>
                            <div style="font-weight: bold; color: var(--secondary-color);" id="jumlah_pembelian">-</div>
                        </div>
                        <div>
                            <div style="color: #6b7280; font-size: 12px;">Stok Setelah Pembelian</div>
                            <div style="font-weight: bold; color: var(--warning-color);" id="stok_setelah">-</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Info Box -->
            <div style="margin: 20px 0; padding: 15px; background-color: rgba(37, 99, 235, 0.05); border-left: 4px solid var(--primary-color); border-radius: 6px;">
                <div style="display: flex; gap: 10px; align-items: start;">
                    <i class="fas fa-info-circle" style="color: var(--primary-color); margin-top: 3px;"></i>
                    <div style="font-size: 13px; color: #6b7280;">
                        <strong style="color: var(--primary-color);">Catatan:</strong>
                        <ul style="margin: 5px 0 0 20px; line-height: 1.8;">
                            <li>Stok bahan akan otomatis bertambah sesuai jumlah pembelian</li>
                            <li>Harga beli per satuan akan di-update (jika berbeda)</li>
                            <li>Pastikan satuan dan jumlah sudah benar sebelum menyimpan</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Buttons -->
            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--border-color);">
                <a href="index.php?page=list_bahan" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Pembelian
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Update info bahan saat pilih bahan
function updateBahanInfo() {
    const select = document.getElementById('bahan_id');
    const option = select.options[select.selectedIndex];
    
    if (select.value) {
        const satuan = option.getAttribute('data-satuan');
        const harga = parseFloat(option.getAttribute('data-harga'));
        const stok = parseFloat(option.getAttribute('data-stok'));
        
        // Update satuan display
        document.getElementById('satuan_display').value = satuan.toUpperCase();
        
        // Update harga beli (default dari database)
        document.getElementById('harga_beli_satuan').value = harga;
        
        // Show info stok
        document.getElementById('info_stok').style.display = 'block';
        document.getElementById('stok_sekarang').textContent = stok.toFixed(2) + ' ' + satuan;
        
        // Hitung total
        hitungTotal();
    } else {
        document.getElementById('satuan_display').value = '';
        document.getElementById('harga_beli_satuan').value = '';
        document.getElementById('info_stok').style.display = 'none';
    }
}

// Hitung total harga & update stok info
function hitungTotal() {
    const jumlah = parseFloat(document.getElementById('jumlah_beli').value) || 0;
    const harga = parseFloat(document.getElementById('harga_beli_satuan').value) || 0;
    const total = jumlah * harga;
    
    // Update total display
    document.getElementById('total_harga_display').value = 'Rp ' + formatNumber(total);
    document.getElementById('total_harga').value = total;
    
    // Update info pembelian & stok setelah
    const select = document.getElementById('bahan_id');
    if (select.value) {
        const option = select.options[select.selectedIndex];
        const satuan = option.getAttribute('data-satuan');
        const stok_sekarang = parseFloat(option.getAttribute('data-stok'));
        const stok_setelah = stok_sekarang + jumlah;
        
        document.getElementById('jumlah_pembelian').textContent = jumlah.toFixed(2) + ' ' + satuan;
        document.getElementById('stok_setelah').textContent = stok_setelah.toFixed(2) + ' ' + satuan;
    }
}

// Format angka dengan separator
function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// Form validation
document.getElementById('formPembelian').addEventListener('submit', function(e) {
    const bahan_id = document.getElementById('bahan_id').value;
    const jumlah = parseFloat(document.getElementById('jumlah_beli').value);
    const harga = parseFloat(document.getElementById('harga_beli_satuan').value);
    
    if (!bahan_id) {
        e.preventDefault();
        alert('Pilih bahan terlebih dahulu!');
        return false;
    }
    
    if (jumlah <= 0) {
        e.preventDefault();
        alert('Jumlah beli harus lebih besar dari 0!');
        return false;
    }
    
    if (harga <= 0) {
        e.preventDefault();
        alert('Harga beli harus lebih besar dari 0!');
        return false;
    }
    
    return true;
});
</script>

<style>
@media (max-width: 768px) {
    div[style*="grid-template-columns: 1fr 1fr"],
    div[style*="grid-template-columns: repeat(3, 1fr)"] {
        grid-template-columns: 1fr !important;
    }
}
</style>