<?php
/**
 * ============================================
 * FORM TAMBAH MENU
 * ============================================
 */

// Generate kode menu otomatis
$kode_menu = generateKode('MN', 'menu_makanan', 'kode_menu');

// Ambil daftar kategori
$kategori_list = fetchAll("SELECT id, nama_kategori FROM kategori_menu ORDER BY nama_kategori ASC");

if (count($kategori_list) == 0) {
    $_SESSION['warning'] = 'Silakan tambahkan kategori menu terlebih dahulu!';
    header('Location: index.php?page=list_kategori');
    exit();
}
?>

<!-- Page Header -->
<div class="flex-between" style="margin-bottom: 20px;">
    <div>
        <h2 style="margin-bottom: 5px;">Tambah Menu Makanan</h2>
        <p style="color: #6b7280;">Tambahkan menu baru (Resep ditambahkan setelah ini)</p>
    </div>
    <a href="index.php?page=list_menu" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="fas fa-plus-circle"></i> Form Tambah Menu
    </div>
    <div class="card-body">
        <form action="config/menu_proses.php?action=create" method="POST" enctype="multipart/form-data" id="formTambahMenu">
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
                <!-- Kolom Kiri -->
                <div>
                    <div class="form-group">
                        <label class="form-label required">Kode Menu</label>
                        <input 
                            type="text" 
                            name="kode_menu" 
                            class="form-control" 
                            value="<?php echo $kode_menu; ?>" 
                            readonly
                            style="background-color: var(--light-color);"
                        >
                        <small style="color: #6b7280;">Kode otomatis</small>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label required">Nama Menu</label>
                        <input 
                            type="text" 
                            name="nama_menu" 
                            class="form-control" 
                            placeholder="Contoh: Nasi Goreng Spesial" 
                            required
                            autofocus
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label required">Kategori</label>
                        <select name="kategori_id" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategori_list as $kat): ?>
                            <option value="<?php echo $kat['id']; ?>">
                                <?php echo htmlspecialchars($kat['nama_kategori']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label required">Harga Jual</label>
                        <input 
                            type="number" 
                            name="harga_jual" 
                            class="form-control" 
                            placeholder="15000" 
                            step="100"
                            min="0"
                            required
                        >
                        <small style="color: #6b7280;">Harga Modal akan dihitung dari resep</small>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label required">Status Menu</label>
                        <select name="status" class="form-control" required>
                            <option value="tersedia">Tersedia</option>
                            <option value="habis">Habis</option>
                            <option value="tidak_tersedia">Tidak Tersedia</option>
                        </select>
                    </div>
                </div>
                
                <!-- Kolom Kanan - Upload Foto -->
                <div>
                    <div class="form-group">
                        <label class="form-label">Foto Menu (Opsional)</label>
                        <div style="border: 2px dashed var(--border-color); border-radius: 8px; padding: 20px; text-align: center; background-color: var(--light-color);">
                            <div id="preview-container" style="margin-bottom: 15px;">
                                <img id="preview-image" src="" alt="Preview" style="max-width: 100%; max-height: 200px; display: none; border-radius: 8px;">
                                <div id="preview-placeholder" style="color: #9ca3af;">
                                    <i class="fas fa-image" style="font-size: 48px; margin-bottom: 10px;"></i>
                                    <p style="margin: 0; font-size: 13px;">Preview foto akan muncul di sini</p>
                                </div>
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
                                Format: JPG, JPEG, PNG (Max 2MB)
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Info Box -->
            <div style="margin: 20px 0; padding: 15px; background-color: rgba(37, 99, 235, 0.05); border-left: 4px solid var(--primary-color); border-radius: 6px;">
                <div style="display: flex; gap: 10px; align-items: start;">
                    <i class="fas fa-info-circle" style="color: var(--primary-color); margin-top: 3px;"></i>
                    <div style="font-size: 13px; color: #6b7280;">
                        <strong style="color: var(--primary-color);">Langkah Selanjutnya:</strong>
                        <ol style="margin: 5px 0 0 20px; line-height: 1.8;">
                            <li>Setelah menyimpan menu, Anda akan diarahkan ke halaman <strong>Kelola Resep</strong></li>
                            <li>Tambahkan bahan-bahan yang dibutuhkan beserta jumlahnya</li>
                            <li>Sistem akan otomatis menghitung <strong>Harga Modal (HPP)</strong> dan <strong>Margin Keuntungan</strong></li>
                        </ol>
                    </div>
                </div>
            </div>
            
            <!-- Buttons -->
            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--border-color);">
                <a href="index.php?page=list_menu" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan & Lanjut ke Resep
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
            placeholder.style.display = 'none';
        }
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.style.display = 'none';
        placeholder.style.display = 'block';
    }
}

// Form validation
document.getElementById('formTambahMenu').addEventListener('submit', function(e) {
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
    
    // Validasi file upload
    const fileInput = document.getElementById('foto_menu');
    if (fileInput.files.length > 0) {
        const file = fileInput.files[0];
        const fileSize = file.size / 1024 / 1024; // MB
        
        if (fileSize > 2) {
            e.preventDefault();
            alert('Ukuran file terlalu besar! Maksimal 2MB');
            return false;
        }
        
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!allowedTypes.includes(file.type)) {
            e.preventDefault();
            alert('Format file tidak diizinkan! Hanya JPG, JPEG, PNG');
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