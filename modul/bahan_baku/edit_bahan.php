<?php
/**
 * ============================================
 * FORM EDIT BAHAN BAKU
 * ============================================
 */

// Ambil ID dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    $_SESSION['error'] = 'ID bahan tidak valid!';
    header('Location: index.php?page=list_bahan');
    exit();
}

// Ambil data bahan
$query = "SELECT * FROM bahan_baku WHERE id = $id";
$bahan = fetchOne($query);

if (!$bahan) {
    $_SESSION['error'] = 'Data bahan tidak ditemukan!';
    header('Location: index.php?page=list_bahan');
    exit();
}
?>

<!-- Page Header -->
<div class="flex-between" style="margin-bottom: 20px;">
    <div>
        <h2 style="margin-bottom: 5px;">Edit Bahan Baku</h2>
        <p style="color: #6b7280;">Edit data bahan: <strong><?php echo htmlspecialchars($bahan['nama_bahan']); ?></strong></p>
    </div>
    <a href="index.php?page=list_bahan" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="fas fa-edit"></i> Form Edit Bahan Baku
    </div>
    <div class="card-body">
        <form action="config/bahan_proses.php?action=update" method="POST" id="formEditBahan">
            <input type="hidden" name="id" value="<?php echo $bahan['id']; ?>">
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <!-- Kode Bahan -->
                <div class="form-group">
                    <label class="form-label">Kode Bahan</label>
                    <input 
                        type="text" 
                        class="form-control" 
                        value="<?php echo htmlspecialchars($bahan['kode_bahan']); ?>" 
                        readonly
                        style="background-color: var(--light-color);"
                    >
                    <small style="color: #6b7280;">Kode tidak bisa diubah</small>
                </div>
                
                <!-- Nama Bahan -->
                <div class="form-group">
                    <label class="form-label required">Nama Bahan</label>
                    <input 
                        type="text" 
                        name="nama_bahan" 
                        class="form-control" 
                        value="<?php echo htmlspecialchars($bahan['nama_bahan']); ?>"
                        required
                        autofocus
                    >
                </div>
                
                <!-- Satuan -->
                <div class="form-group">
                    <label class="form-label required">Satuan</label>
                    <select name="satuan" class="form-control" required>
                        <option value="">-- Pilih Satuan --</option>
                        <option value="kg" <?php echo $bahan['satuan'] == 'kg' ? 'selected' : ''; ?>>Kilogram (kg)</option>
                        <option value="gram" <?php echo $bahan['satuan'] == 'gram' ? 'selected' : ''; ?>>Gram</option>
                        <option value="liter" <?php echo $bahan['satuan'] == 'liter' ? 'selected' : ''; ?>>Liter</option>
                        <option value="ml" <?php echo $bahan['satuan'] == 'ml' ? 'selected' : ''; ?>>Mililiter (ml)</option>
                        <option value="pcs" <?php echo $bahan['satuan'] == 'pcs' ? 'selected' : ''; ?>>Pieces (pcs)</option>
                        <option value="sachet" <?php echo $bahan['satuan'] == 'sachet' ? 'selected' : ''; ?>>Sachet</option>
                    </select>
                </div>
                
                <!-- Harga Beli Per Satuan -->
                <div class="form-group">
                    <label class="form-label required">Harga Beli Per Satuan</label>
                    <input 
                        type="number" 
                        name="harga_beli_per_satuan" 
                        class="form-control" 
                        value="<?php echo $bahan['harga_beli_per_satuan']; ?>"
                        step="0.01"
                        min="0"
                        required
                    >
                </div>
                
                <!-- Stok Tersedia -->
                <div class="form-group">
                    <label class="form-label">Stok Tersedia</label>
                    <input 
                        type="number" 
                        class="form-control" 
                        value="<?php echo $bahan['stok_tersedia']; ?>"
                        readonly
                        style="background-color: var(--light-color);"
                    >
                    <small style="color: #6b7280;">Update via Pembelian Bahan</small>
                </div>
                
                <!-- Stok Minimum -->
                <div class="form-group">
                    <label class="form-label required">Stok Minimum</label>
                    <input 
                        type="number" 
                        name="stok_minimum" 
                        class="form-control" 
                        value="<?php echo $bahan['stok_minimum']; ?>"
                        step="0.01"
                        min="0"
                        required
                    >
                </div>
            </div>
            
            <!-- Info Status Stok -->
            <?php if ($bahan['stok_tersedia'] < $bahan['stok_minimum']): ?>
            <div style="margin: 20px 0; padding: 15px; background-color: rgba(239, 68, 68, 0.05); border-left: 4px solid var(--danger-color); border-radius: 6px;">
                <div style="display: flex; gap: 10px; align-items: start;">
                    <i class="fas fa-exclamation-triangle" style="color: var(--danger-color); margin-top: 3px;"></i>
                    <div style="font-size: 13px;">
                        <strong style="color: var(--danger-color);">Peringatan:</strong>
                        <p style="margin: 5px 0 0 0; color: #6b7280;">
                            Stok bahan ini sedang menipis! Segera lakukan pembelian bahan.
                        </p>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- History Info -->
            <div style="margin: 20px 0; padding: 15px; background-color: var(--light-color); border-radius: 6px;">
                <div style="font-size: 13px; color: #6b7280;">
                    <div style="margin-bottom: 5px;">
                        <strong>Dibuat:</strong> <?php echo formatDateTime($bahan['created_at']); ?>
                    </div>
                    <div>
                        <strong>Terakhir Update:</strong> <?php echo formatDateTime($bahan['updated_at']); ?>
                    </div>
                </div>
            </div>
            
            <!-- Buttons -->
            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--border-color);">
                <a href="index.php?page=list_bahan" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Bahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Form validation
document.getElementById('formEditBahan').addEventListener('submit', function(e) {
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