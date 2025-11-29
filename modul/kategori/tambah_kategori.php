<?php
/**
 * ============================================
 * FORM TAMBAH KATEGORI MENU
 * ============================================
 */
?>

<!-- Page Header -->
<div class="flex-between" style="margin-bottom: 20px;">
    <div>
        <h2 style="margin-bottom: 5px;">Tambah Kategori Menu</h2>
        <p style="color: #6b7280;">Tambahkan kategori menu baru</p>
    </div>
    <a href="index.php?page=list_kategori" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="fas fa-plus-circle"></i> Form Tambah Kategori
    </div>
    <div class="card-body">
        <form action="config/kategori_proses.php?action=create" method="POST" id="formTambahKategori">
            <div class="form-group">
                <label class="form-label required">Nama Kategori</label>
                <input 
                    type="text" 
                    name="nama_kategori" 
                    class="form-control" 
                    placeholder="Contoh: Makanan Berat, Minuman, Snack, Dessert" 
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
                ></textarea>
                <small style="color: #6b7280;">Jelaskan kategori ini untuk apa</small>
            </div>
            
            <!-- Info Box -->
            <div style="margin: 20px 0; padding: 15px; background-color: rgba(37, 99, 235, 0.05); border-left: 4px solid var(--primary-color); border-radius: 6px;">
                <div style="display: flex; gap: 10px; align-items: start;">
                    <i class="fas fa-info-circle" style="color: var(--primary-color); margin-top: 3px;"></i>
                    <div style="font-size: 13px; color: #6b7280;">
                        <strong style="color: var(--primary-color);">Contoh Kategori:</strong>
                        <ul style="margin: 5px 0 0 20px; line-height: 1.8;">
                            <li><strong>Makanan Berat:</strong> Nasi, Mie, Pasta, dll</li>
                            <li><strong>Minuman:</strong> Kopi, Teh, Jus, dll</li>
                            <li><strong>Snack:</strong> Gorengan, Roti, Kue, dll</li>
                            <li><strong>Dessert:</strong> Es Krim, Puding, dll</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Buttons -->
            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--border-color);">
                <a href="index.php?page=list_kategori" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Kategori
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Form validation
document.getElementById('formTambahKategori').addEventListener('submit', function(e) {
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