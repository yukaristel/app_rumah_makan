<?php
/**
 * ============================================
 * FORM TAMBAH BAHAN KE RESEP
 * ============================================
 */

// Ambil menu_id dari URL
$menu_id = isset($_GET['menu_id']) ? (int)$_GET['menu_id'] : 0;

if ($menu_id <= 0) {
    $_SESSION['error'] = 'ID menu tidak valid!';
    header('Location: index.php?page=list_menu');
    exit();
}

// Ambil data menu
$menu = fetchOne("SELECT * FROM menu_makanan WHERE id = $menu_id");
if (!$menu) {
    $_SESSION['error'] = 'Data menu tidak ditemukan!';
    header('Location: index.php?page=list_menu');
    exit();
}

// Ambil daftar bahan yang belum ada di resep
$query_bahan = "SELECT b.* FROM bahan_baku b 
                WHERE b.id NOT IN (
                    SELECT bahan_id FROM resep_menu WHERE menu_id = $menu_id
                )
                ORDER BY b.nama_bahan ASC";
$bahan_list = fetchAll($query_bahan);

if (count($bahan_list) == 0) {
    $_SESSION['warning'] = 'Semua bahan sudah ditambahkan ke resep menu ini!';
    header('Location: index.php?page=resep_menu&id=' . $menu_id);
    exit();
}
?>

<!-- Page Header -->
<div class="flex-between" style="margin-bottom: 20px;">
    <div>
        <h2 style="margin-bottom: 5px;">Tambah Bahan ke Resep</h2>
        <p style="color: #6b7280;">Menu: <strong><?php echo htmlspecialchars($menu['nama_menu']); ?></strong></p>
    </div>
    <a href="index.php?page=resep_menu&id=<?php echo $menu_id; ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="fas fa-plus-circle"></i> Form Tambah Bahan
    </div>
    <div class="card-body">
        <form action="config/resep_proses.php?action=create" method="POST" id="formTambahResep">
            <input type="hidden" name="menu_id" value="<?php echo $menu_id; ?>">
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <!-- Pilih Bahan -->
                <div class="form-group">
                    <label class="form-label required">Pilih Bahan</label>
                    <select name="bahan_id" id="bahan_id" class="form-control" required onchange="updateBahanInfo()">
                        <option value="">-- Pilih Bahan --</option>
                        <?php foreach ($bahan_list as $bahan): ?>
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
                
                <!-- Jumlah Bahan -->
                <div class="form-group">
                    <label class="form-label required">Jumlah yang Dibutuhkan</label>
                    <div style="display: flex; gap: 10px;">
                        <input 
                            type="number" 
                            name="jumlah_bahan" 
                            id="jumlah_bahan"
                            class="form-control" 
                            placeholder="0" 
                            step="0.01"
                            min="0.01"
                            required
                            oninput="hitungBiaya()"
                            style="flex: 1;"
                        >
                        <input 
                            type="text" 
                            id="satuan_display"
                            class="form-control" 
                            readonly
                            style="width: 100px; background-color: var(--light-color);"
                            placeholder="satuan"
                        >
                    </div>
                </div>
                
                <!-- Harga Beli Per Satuan (readonly) -->
                <div class="form-group">
                    <label class="form-label">Harga Beli Per Satuan</label>
                    <input 
                        type="text" 
                        id="harga_display"
                        class="form-control" 
                        readonly
                        style="background-color: var(--light-color);"
                        placeholder="Pilih bahan dulu"
                    >
                    <input type="hidden" name="harga_beli_per_satuan" id="harga_beli_per_satuan" value="0">
                </div>
                
                <!-- Biaya Bahan (Auto Calculate) -->
                <div class="form-group">
                    <label class="form-label">Biaya Bahan</label>
                    <input 
                        type="text" 
                        id="biaya_display"
                        class="form-control" 
                        readonly
                        style="background-color: var(--light-color); font-weight: bold; font-size: 16px; color: var(--primary-color);"
                        value="Rp 0"
                    >
                    <input type="hidden" name="biaya_bahan" id="biaya_bahan" value="0">
                </div>
            </div>
            
            <!-- Info Stok -->
            <div id="info_stok" style="display: none; margin: 20px 0; padding: 15px; background-color: var(--light-color); border-radius: 6px;">
                <div style="font-size: 13px;">
                    <strong>Stok Tersedia:</strong> 
                    <span id="stok_tersedia" style="color: var(--primary-color); font-weight: bold;">-</span>
                </div>
            </div>
            
            <!-- Info Box -->
            <div style="margin: 20px 0; padding: 15px; background-color: rgba(37, 99, 235, 0.05); border-left: 4px solid var(--primary-color); border-radius: 6px;">
                <div style="display: flex; gap: 10px; align-items: start;">
                    <i class="fas fa-info-circle" style="color: var(--primary-color); margin-top: 3px;"></i>
                    <div style="font-size: 13px; color: #6b7280;">
                        <strong style="color: var(--primary-color);">Contoh Perhitungan:</strong>
                        <ul style="margin: 5px 0 0 20px; line-height: 1.8;">
                            <li>Jika Beras: Rp 12.000/kg dan Anda butuh 200 gram (0.2 kg)</li>
                            <li>Maka Biaya = 0.2 × Rp 12.000 = <strong>Rp 2.400</strong></li>
                            <li>Pastikan satuan sudah sesuai!</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Buttons -->
            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--border-color);">
                <a href="index.php?page=resep_menu&id=<?php echo $menu_id; ?>" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Tambah ke Resep
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Update info bahan saat pilih
function updateBahanInfo() {
    const select = document.getElementById('bahan_id');
    const option = select.options[select.selectedIndex];
    
    if (select.value) {
        const satuan = option.getAttribute('data-satuan');
        const harga = parseFloat(option.getAttribute('data-harga'));
        const stok = parseFloat(option.getAttribute('data-stok'));
        
        // Update displays
        document.getElementById('satuan_display').value = satuan.toUpperCase();
        document.getElementById('harga_display').value = 'Rp ' + formatNumber(harga);
        document.getElementById('harga_beli_per_satuan').value = harga;
        
        // Show stok info
        document.getElementById('info_stok').style.display = 'block';
        document.getElementById('stok_tersedia').textContent = stok.toFixed(2) + ' ' + satuan;
        
        // Hitung biaya
        hitungBiaya();
    } else {
        document.getElementById('satuan_display').value = '';
        document.getElementById('harga_display').value = '';
        document.getElementById('harga_beli_per_satuan').value = 0;
        document.getElementById('info_stok').style.display = 'none';
        document.getElementById('biaya_display').value = 'Rp 0';
        document.getElementById('biaya_bahan').value = 0;
    }
}

// Hitung biaya otomatis
function hitungBiaya() {
    const jumlah = parseFloat(document.getElementById('jumlah_bahan').value) || 0;
    const harga = parseFloat(document.getElementById('harga_beli_per_satuan').value) || 0;
    const biaya = jumlah * harga;
    
    document.getElementById('biaya_display').value = 'Rp ' + formatNumber(biaya);
    document.getElementById('biaya_bahan').value = biaya;
}

// Format number dengan separator
function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// Form validation
document.getElementById('formTambahResep').addEventListener('submit', function(e) {
    const bahan_id = document.getElementById('bahan_id').value;
    const jumlah = parseFloat(document.getElementById('jumlah_bahan').value);
    
    if (!bahan_id) {
        e.preventDefault();
        alert('Pilih bahan terlebih dahulu!');
        return false;
    }
    
    if (jumlah <= 0) {
        e.preventDefault();
        alert('Jumlah bahan harus lebih besar dari 0!');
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