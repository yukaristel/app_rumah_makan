<?php
/**
 * ============================================
 * FORM EDIT KATEGORI MENU
 * ============================================
 */

// Ambil ID dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    $_SESSION['error'] = 'ID kategori tidak valid!';
    header('Location: index.php?page=list_kategori');
    exit();
}

// Ambil data kategori
$query = "SELECT * FROM kategori_menu WHERE id = $id";
$kategori = fetchOne($query);

if (!$kategori) {
    $_SESSION['error'] = 'Data kategori tidak ditemukan!';
    header('Location: index.php?page=list_kategori');
    exit();
}

// Hitung jumlah menu di kategori ini
$query_menu = "SELECT COUNT(*) as total FROM menu_makanan WHERE kategori_id = $id";
$stat = fetchOne($query_menu);
?>

<!-- Page Header -->
<div class="flex-between" style="margin-bottom: 20px;">
    <div>
        <h2 style="margin-bottom: 5px;">Edit Kategori Menu</h2>
        <p style="color: #6b7280;">Edit kategori: <strong><?php echo htmlspecialchars($kategori['nama_kategori']); ?></strong></p>
    </div>
    <a href="index.php?page=list_kategori" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="fas fa-edit"></i> Form Edit Kategori
    </div>
    <div class="card-body">
        <form action="config/kategori_proses.php?action=update" method="POST" id="formEditKategori">
            <input type="hidden" name="id" value="<?php echo $kategori['id']; ?>">
            
            <div class="form-group">
                <label class="form-label required">Nama Kategori</label>
                <input 
                    type="text" 
                    name="nama_kategori" 
                    class="form-control" 
                    value="<?php echo htmlspecialchars($kategori['nama_kategori']); ?>"
                    required
                    autofocus
                >
            </div>
            
            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea 
                    name="deskripsi" 
                    class="form-control" 
                    rows="4"
                    placeholder="Deskripsi kategori (opsional)"
                ><?php echo htmlspecialchars($kategori['deskripsi']); ?></textarea>
            </div>
            
            <!-- Info Jumlah Menu -->
            <div style="margin: 20px 0; padding: 15px; background-color: var(--light-color); border-radius: 6px;">
                <div style="font-size: 13px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <span style="color: #6b7280;">Jumlah Menu di Kategori Ini:</span>
                        <strong style="color: var(--primary-color);">
                            <i class="fas fa-utensils"></i> <?php echo $stat['total']; ?> Menu
                        </strong>
                    </div>
                    <div style="padding-top: 10px; border-top: 1px solid var(--border-color); color: #6b7280;">
                        <strong>Dibuat:</strong> <?php echo formatDateTime($kategori['created_at']); ?>
                        <br>
                        <strong>Terakhir Update:</strong> <?php echo formatDateTime($kategori['updated_at']); ?>
                    </div>
                </div>
            </div>
            
            <!-- Warning jika ada menu -->
            <?php if ($stat['total'] > 0): ?>
            <div style="margin: 20px 0; padding: 15px; background-color: rgba(245, 158, 11, 0.05); border-left: 4px solid var(--warning-color); border-radius: 6px;">
                <div style="display: flex; gap: 10px; align-items: start;">
                    <i class="fas fa-exclamation-triangle" style="color: var(--warning-color); margin-top: 3px;"></i>
                    <div style="font-size: 13px;">
                        <strong style="color: var(--warning-color);">Perhatian:</strong>
                        <p style="margin: 5px 0 0 0; color: #6b7280;">
                            Kategori ini memiliki <?php echo $stat['total']; ?> menu. Pastikan perubahan nama tidak membingungkan.
                        </p>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Buttons -->
            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--border-color);">
                <a href="index.php?page=list_kategori" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Kategori
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Form validation
document.getElementById('formEditKategori').addEventListener('submit', function(e) {
    const nama = document.querySelector('[name="nama_kategori"]').value.trim();
    
    if (!nama) {
        e.preventDefault();
        alert('Nama kategori harus diisi!');
        return false;
    }
    
    if (nama.length < 3) {
        e.preventDefault();
        alert('Nama kategori minimal 3 karakter!');
        return false;
    }
    
    return true;
});
</script>