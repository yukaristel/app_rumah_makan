<?php
/**
 * ============================================
 * FORM TAMBAH BAHAN BAKU
 * ============================================
 */

// Generate kode bahan otomatis
$kode_bahan = generateKode('BHN', 'bahan_baku', 'kode_bahan');
?>

<!-- Page Header -->
<div class="flex-between" style="margin-bottom: 20px;">
    <div>
        <h2 style="margin-bottom: 5px;">Tambah Bahan Baku</h2>
        <p style="color: #6b7280;">Tambahkan bahan baku baru</p>
    </div>
    <a href="index.php?page=list_bahan" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="fas fa-plus-circle"></i> Form Tambah Bahan Baku
    </div>
    <div class="card-body">
        <form action="config/bahan_proses.php?action=create" method="POST" id="formTambahBahan">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <!-- Kode Bahan -->
                <div class="form-group">
                    <label class="form-label required">Kode Bahan</label>
                    <input 
                        type="text" 
                        name="kode_bahan" 
                        class="form-control" 
                        value="<?php echo $kode_bahan; ?>" 
                        readonly
                        style="background-color: var(--light-color);"
                    >
                    <small style="color: #6b7280;">Kode otomatis</small>
                </div>
                
                <!-- Nama Bahan -->
                <div class="form-group">
                    <label class="form-label required">Nama Bahan</label>
                    <input 
                        type="text" 
                        name="nama_bahan" 
                        class="form-control" 
                        placeholder="Contoh: Beras Premium" 
                        required
                        autofocus
                    >
                </div>
                
                <!-- Satuan -->
                <div class="form-group">
                    <label class="form-label required">Satuan</label>
                    <select name="satuan" class="form-control" required>
                        <option value="">-- Pilih Satuan --</option>
                        <option value="kg">Kilogram (kg)</option>
                        <option value="gram">Gram</option>
                        <option value="liter">Liter</option>
                        <option value="ml">Mililiter (ml)</option>
                        <option value="pcs">Pieces (pcs)</option>
                        <option value="sachet">Sachet</option>
                    </select>
                </div>
                
                <!-- Harga Beli Per Satuan -->
                <div class="form-group">
                    <label class="form-label required">Harga Beli Per Satuan</label>
                    <input 
                        type="number" 
                        name="harga_beli_per_satuan" 
                        class="form-control" 
                        placeholder="0" 
                        step="0.01"
                        min="0"
                        required
                    >
                    <small style="color: #6b7280;">Masukkan angka tanpa titik/koma</small>
                </div>
                
                <!-- Stok Tersedia (Awal) -->
                <div class="form-group">
                    <label class="form-label">Stok Awal (Opsional)</label>
                    <input 
                        type="number" 
                        name="stok_tersedia" 
                        class="form-control" 
                        placeholder="0" 
                        step="0.01"
                        min="0"
                        value="0"
                    >
                    <small style="color: #6b7280;">Bisa diisi saat pembelian</small>
                </div>
                
                <!-- Stok Minimum -->
                <div class="form-group">
                    <label class="form-label required">Stok Minimum (Batas Alert)</label>
                    <input 
                        type="number" 
                        name="stok_minimum" 
                        class="form-control" 
                        placeholder="10" 
                        step="0.01"
                        min="0"
                        required
                    >
                    <small style="color: #6b7280;">Alert jika stok < nilai ini</small>
                </div>
            </div>
            
            <!-- Info Box -->
            <div style="margin: 20px 0; padding: 15px; background-color: rgba(37, 99, 235, 0.05); border-left: 4px solid var(--primary-color); border-radius: 6px;">
                <div style="display: flex; gap: 10px; align-items: start;">
                    <i class="fas fa-info-circle" style="color: var(--primary-color); margin-top: 3px;"></i>
                    <div style="font-size: 13px; color: #6b7280;">
                        <strong style="color: var(--primary-color);">Tips:</strong>
                        <ul style="margin: 5px 0 0 20px; line-height: 1.8;">
                            <li>Gunakan satuan yang konsisten untuk setiap jenis bahan</li>
                            <li>Set stok minimum sesuai kebutuhan harian/mingguan</li>
                            <li>Stok awal bisa diisi 0, tambahkan melalui menu Pembelian Bahan</li>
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
                    <i class="fas fa-save"></i> Simpan Bahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Form validation
document.getElementById('formTambahBahan').addEventListener('submit', function(e) {
    const nama = document.querySelector('[name="nama_bahan"]').value.trim();
    const satuan = document.querySelector('[name="satuan"]').value;
    const harga = document.querySelector('[name="harga_beli_per_satuan"]').value;
    const stok_min = document.querySelector('[name="stok_minimum"]').value;
    
    if (!nama || !satuan || !harga || !stok_min) {
        e.preventDefault();
        alert('Mohon lengkapi semua field yang wajib diisi (*)');
        return false;
    }
    
    if (parseFloat(harga) <= 0) {
        e.preventDefault();
        alert('Harga beli harus lebih besar dari 0');
        return false;
    }
    
    if (parseFloat(stok_min) < 0) {
        e.preventDefault();
        alert('Stok minimum tidak boleh negatif');
        return false;
    }
    
    return true;
});
</script>

<style>
@media (max-width: 768px) {
    div[style*="grid-template-columns: 1fr 1fr"] {
        grid-template-columns: 1fr !important;
    }
}
</style>