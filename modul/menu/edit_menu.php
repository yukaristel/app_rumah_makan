<?php
/**
 * ============================================
 * FORM EDIT MENU
 * ============================================
 */

// Ambil ID dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    $_SESSION['error'] = 'ID menu tidak valid!';
    header('Location: index.php?page=list_menu');
    exit();
}

// Ambil data menu
$query = "SELECT m.*, k.nama_kategori 
          FROM menu_makanan m 
          JOIN kategori_menu k ON m.kategori_id = k.id 
          WHERE m.id = $id";
$menu = fetchOne($query);

if (!$menu) {
    $_SESSION['error'] = 'Data menu tidak ditemukan!';
    header('Location: index.php?page=list_menu');
    exit();
}

// Ambil daftar kategori
$kategori_list = fetchAll("SELECT id, nama_kategori FROM kategori_menu ORDER BY nama_kategori ASC");
?>

<!-- Page Header -->
<div class="flex-between" style="margin-bottom: 20px;">
    <div>
        <h2 style="margin-bottom: 5px;">Edit Menu</h2>
        <p style="color: #6b7280;">Edit data menu: <strong><?php echo htmlspecialchars($menu['nama_menu']); ?></strong></p>
    </div>
    <a href="index.php?page=list_menu" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="fas fa-edit"></i> Form Edit Menu
    </div>
    <div class="card-body">
        <form action="config/menu_proses.php?action=update" method="POST" enctype="multipart/form-data" id="formEditMenu">
            <input type="hidden" name="id" value="<?php echo $menu['id']; ?>">
            <input type="hidden" name="foto_lama" value="<?php echo $menu['foto_menu']; ?>">
            
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
                <!-- Kolom Kiri -->
                <div>
                    <div class="form-group">
                        <label class="form-label">Kode Menu</label>
                        <input 
                            type="text" 
                            class="form-control" 
                            value="<?php echo htmlspecialchars($menu['kode_menu']); ?>" 
                            readonly
                            style="background-color: var(--light-color);"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label required">Nama Menu</label>
                        <input 
                            type="text" 
                            name="nama_menu" 
                            class="form-control" 
                            value="<?php echo htmlspecialchars($menu['nama_menu']); ?>"
                            required
                            autofocus
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label required">Kategori</label>
                        <select name="kategori_id" class="form-control" required>
                            <?php foreach ($kategori_list as $kat): ?>
                            <option value="<?php echo $kat['id']; ?>" <?php echo $menu['kategori_id'] == $kat['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($kat['nama_kategori']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Harga Modal (HPP)</label>
                        <input 
                            type="text" 
                            class="form-control" 
                            value="<?php echo formatRupiah($menu['harga_modal']); ?>" 
                            readonly
                            style="background-color: var(--light-color); color: var(--danger-color); font-weight: bold;"
                        >
                        <small style="color: #6b7280;">Dihitung otomatis dari resep</small>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label required">Harga Jual</label>
                        <input 
                            type="number" 
                            name="harga_jual" 
                            class="form-control" 
                            value="<?php echo $menu['harga_jual']; ?>"
                            step="100"
                            min="0"
                            required
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Margin Keuntungan</label>
                        <input 
                            type="text" 
                            class="form-control" 
                            value="<?php echo formatRupiah($menu['margin_keuntungan']); ?>" 
                            readonly
                            style="background-color: var(--light-color); color: var(--secondary-color); font-weight: bold;"
                        >
                        <small style="color: #6b7280;">
                            <?php 
                            $persen = $menu['harga_jual'] > 0 ? ($menu['margin_keuntungan'] / $menu['harga_jual']) * 100 : 0;
                            echo number_format($persen, 1) . '% dari harga jual';
                            ?>
                        </small>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label required">Status Menu</label>
                        <select name="status" class="form-control" required>
                            <option value="tersedia" <?php echo $menu['status'] == 'tersedia' ? 'selected' : ''; ?>>Tersedia</option>
                            <option value="habis" <?php echo $menu['status'] == 'habis' ? 'selected' : ''; ?>>Habis</option>
                            <option value="tidak_tersedia" <?php echo $menu['status'] == 'tidak_tersedia' ? 'selected' : ''; ?>>Tidak Tersedia</option>
                        </select>
                    </div>
                </div>
                
                <!-- Kolom Kanan - Upload Foto -->
                <div>
                    <div class="form-group">
                        <label class="form-label">Foto Menu</label>
                        <div style="border: 2px dashed var(--border-color); border-radius: 8px; padding: 20px; text-align: center; background-color: var(--light-color);">
                            <div id="preview-container" style="margin-bottom: 15px;">
                                <?php if ($menu['foto_menu'] && file_exists("uploads/menu/" . $menu['foto_menu'])): ?>
                                <img id="preview-image" src="uploads/menu/<?php echo $menu['foto_menu']; ?>" alt="Current" style="max-width: 100%; max-height: 200px; border-radius: 8px;">
                                <?php else: ?>
                                <img id="preview-image" src="" alt="Preview" style="max-width: 100%; max-height: 200px; display: none; border-radius: 8px;">
                                <div id="preview-placeholder" style="color: #9ca3af;">
                                    <i class="fas fa-image" style="font-size: 48px; margin-bottom: 10px;"></i>
                                    <p style="margin: 0; font-size: 13px;">Belum ada foto</p>
                                </div>
                                <?php endif; ?>
                            </div>
                            <input 
                                type="file" 
                                name="foto_menu" 
                                id="foto_menu"
                                class="form-control" 
                                accept="image/jpeg,image/png,image/jpg"
                                onchange="previewImage(this, 'preview-image')"
                            >
                            <small style="color: #6b7280; display: block; margin-top: 10px;">
                                Upload foto baru untuk mengganti (Max 2MB)
                            </small>
                        </div>
                    </div>
                    
                    <!-- Quick Link ke Resep -->
                    <div style="margin-top: 20px; padding: 15px; background-color: rgba(16, 185, 129, 0.05); border-left: 4px solid var(--secondary-color); border-radius: 6px;">
                        <div style="font-size: 13px;">
                            <strong style="color: var(--secondary-color);">Kelola Resep:</strong>
                            <p style="margin: 8px 0; color: #6b7280;">
                                Untuk mengubah harga modal, kelola resep menu ini
                            </p>
                            <a href="index.php?page=resep_menu&id=<?php echo $menu['id']; ?>" class="btn btn-sm btn-success" style="width: 100%;">
                                <i class="fas fa-list"></i> Kelola Resep Menu
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- History Info -->
            <div style="margin: 20px 0; padding: 15px; background-color: var(--light-color); border-radius: 6px;">
                <div style="font-size: 13px; color: #6b7280;">
                    <div style="margin-bottom: 5px;">
                        <strong>Dibuat:</strong> <?php echo formatDateTime($menu['created_at']); ?>
                    </div>
                    <div>
                        <strong>Terakhir Update:</strong> <?php echo formatDateTime($menu['updated_at']); ?>
                    </div>
                </div>
            </div>
            
            <!-- Buttons -->
            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--border-color);">
                <a href="index.php?page=list_menu" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Menu
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Preview image
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    const placeholder = document.getElementById('preview-placeholder');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
            if (placeholder) placeholder.style.display = 'none';
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// Form validation
document.getElementById('formEditMenu').addEventListener('submit', function(e) {
    const nama = document.querySelector('[name="nama_menu"]').value.trim();
    const kategori = document.querySelector('[name="kategori_id"]').value;
    const harga = parseFloat(document.querySelector('[name="harga_jual"]').value);
    
    if (!nama || !kategori) {
        e.preventDefault();
        alert('Mohon lengkapi semua field yang wajib diisi (*)');
        return false;
    }
    
    if (harga <= 0) {
        e.preventDefault();
        alert('Harga jual harus lebih besar dari 0');
        return false;
    }
    
    // Validasi file upload jika ada
    const fileInput = document.getElementById('foto_menu');
    if (fileInput.files.length > 0) {
        const file = fileInput.files[0];
        const fileSize = file.size / 1024 / 1024; // MB
        
        if (fileSize > 2) {
            e.preventDefault();
            alert('Ukuran file terlalu besar! Maksimal 2MB');
            return false;
        }
    }
    
    return true;
});
</script>

<style>
@media (max-width: 768px) {
    div[style*="grid-template-columns: 2fr 1fr"] {
        grid-template-columns: 1fr !important;
    }
}
</style>