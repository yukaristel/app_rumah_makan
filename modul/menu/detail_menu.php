<?php
/**
 * ============================================
 * DETAIL MENU & RESEP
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

// Ambil resep menu
$query_resep = "SELECT 
    r.*,
    b.kode_bahan,
    b.nama_bahan,
    b.harga_beli_per_satuan
FROM resep_menu r
JOIN bahan_baku b ON r.bahan_id = b.id
WHERE r.menu_id = $id
ORDER BY b.nama_bahan ASC";
$resep = fetchAll($query_resep);

// Hitung persentase margin
$persen_margin = $menu['harga_jual'] > 0 ? ($menu['margin_keuntungan'] / $menu['harga_jual']) * 100 : 0;
?>

<!-- Page Header -->
<div class="flex-between" style="margin-bottom: 20px;">
    <div>
        <h2 style="margin-bottom: 5px;">Detail Menu</h2>
        <p style="color: #6b7280;">Informasi lengkap menu dan resep</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="index.php?page=resep_menu&id=<?php echo $menu['id']; ?>" class="btn btn-success">
            <i class="fas fa-edit"></i> Kelola Resep
        </a>
        <a href="index.php?page=list_menu" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px;">
    <!-- Kolom Kiri - Info Menu -->
    <div>
        <!-- Foto Menu -->
        <div class="card" style="margin-bottom: 20px;">
            <div style="height: 300px; background-color: var(--light-color); position: relative; overflow: hidden;">
                <?php if ($menu['foto_menu'] && file_exists("uploads/menu/" . $menu['foto_menu'])): ?>
                    <img src="uploads/menu/<?php echo $menu['foto_menu']; ?>" 
                         alt="<?php echo htmlspecialchars($menu['nama_menu']); ?>"
                         style="width: 100%; height: 100%; object-fit: cover;">
                <?php else: ?>
                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #9ca3af;">
                        <i class="fas fa-image" style="font-size: 64px;"></i>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Info Dasar -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-info-circle"></i> Informasi Menu
            </div>
            <div class="card-body">
                <div style="margin-bottom: 15px;">
                    <div style="font-size: 12px; color: #6b7280; margin-bottom: 3px;">Kode Menu</div>
                    <div style="font-weight: 600;"><?php echo htmlspecialchars($menu['kode_menu']); ?></div>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <div style="font-size: 12px; color: #6b7280; margin-bottom: 3px;">Nama Menu</div>
                    <div style="font-weight: 600; font-size: 18px; color: var(--dark-color);">
                        <?php echo htmlspecialchars($menu['nama_menu']); ?>
                    </div>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <div style="font-size: 12px; color: #6b7280; margin-bottom: 3px;">Kategori</div>
                    <span class="badge badge-primary">
                        <?php echo htmlspecialchars($menu['nama_kategori']); ?>
                    </span>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <div style="font-size: 12px; color: #6b7280; margin-bottom: 3px;">Status</div>
                    <?php 
                    $status_badge = '';
                    switch($menu['status']) {
                        case 'tersedia': $status_badge = 'success'; break;
                        case 'habis': $status_badge = 'warning'; break;
                        case 'tidak_tersedia': $status_badge = 'danger'; break;
                    }
                    ?>
                    <span class="badge badge-<?php echo $status_badge; ?>" style="text-transform: capitalize;">
                        <?php echo str_replace('_', ' ', $menu['status']); ?>
                    </span>
                </div>
                
                <div style="padding-top: 15px; border-top: 1px solid var(--border-color);">
                    <div style="font-size: 11px; color: #9ca3af;">
                        <div style="margin-bottom: 3px;">
                            <strong>Dibuat:</strong> <?php echo formatTanggal($menu['created_at']); ?>
                        </div>
                        <div>
                            <strong>Update:</strong> <?php echo formatTanggal($menu['updated_at']); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Kolom Kanan -->
    <div>
        <!-- Harga & Margin -->
        <div class="card" style="margin-bottom: 20px;">
            <div class="card-header">
                <i class="fas fa-dollar-sign"></i> Analisis Harga
            </div>
            <div class="card-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div style="text-align: center; padding: 20px; background-color: rgba(239, 68, 68, 0.05); border-radius: 8px;">
                        <div style="font-size: 12px; color: #6b7280; margin-bottom: 5px;">Harga Modal (HPP)</div>
                        <div style="font-size: 24px; font-weight: bold; color: var(--danger-color);">
                            <?php echo formatRupiah($menu['harga_modal']); ?>
                        </div>
                    </div>
                    
                    <div style="text-align: center; padding: 20px; background-color: rgba(16, 185, 129, 0.05); border-radius: 8px;">
                        <div style="font-size: 12px; color: #6b7280; margin-bottom: 5px;">Harga Jual</div>
                        <div style="font-size: 24px; font-weight: bold; color: var(--secondary-color);">
                            <?php echo formatRupiah($menu['harga_jual']); ?>
                        </div>
                    </div>
                    
                    <div style="text-align: center; padding: 20px; background-color: rgba(37, 99, 235, 0.05); border-radius: 8px;">
                        <div style="font-size: 12px; color: #6b7280; margin-bottom: 5px;">Margin</div>
                        <div style="font-size: 24px; font-weight: bold; color: var(--primary-color);">
                            <?php echo formatRupiah($menu['margin_keuntungan']); ?>
                        </div>
                        <div style="font-size: 11px; color: #6b7280; margin-top: 5px;">
                            <?php echo number_format($persen_margin, 1); ?>%
                        </div>
                    </div>
                </div>
                
                <!-- Progress Bar Margin -->
                <div>
                    <div style="font-size: 12px; color: #6b7280; margin-bottom: 8px;">Persentase Margin</div>
                    <div style="height: 30px; background-color: var(--light-color); border-radius: 15px; overflow: hidden; position: relative;">
                        <div style="height: 100%; background: linear-gradient(90deg, var(--danger-color), var(--warning-color), var(--secondary-color)); width: <?php echo min($persen_margin, 100); ?>%; transition: width 0.3s;"></div>
                        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-weight: bold; font-size: 13px; color: var(--dark-color);">
                            <?php echo number_format($persen_margin, 1); ?>%
                        </div>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-top: 5px; font-size: 11px; color: #6b7280;">
                        <span>0%</span>
                        <span>50%</span>
                        <span>100%</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Resep Menu -->
        <div class="card">
            <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                <span><i class="fas fa-list"></i> Resep Menu (<?php echo count($resep); ?> bahan)</span>
                <a href="index.php?page=resep_menu&id=<?php echo $menu['id']; ?>" class="btn btn-sm btn-success">
                    <i class="fas fa-edit"></i> Kelola
                </a>
            </div>
            <div class="card-body">
                <?php if (count($resep) > 0): ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Bahan</th>
                                <th class="text-right">Jumlah</th>
                                <th class="text-right">Harga/Satuan</th>
                                <th class="text-right">Biaya</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($resep as $item): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($item['nama_bahan']); ?></strong>
                                    <br>
                                    <small style="color: #6b7280;"><?php echo $item['kode_bahan']; ?></small>
                                </td>
                                <td class="text-right">
                                    <?php echo number_format($item['jumlah_bahan'], 2); ?> 
                                    <small><?php echo $item['satuan']; ?></small>
                                </td>
                                <td class="text-right">
                                    <?php echo formatRupiah($item['harga_beli_per_satuan']); ?>
                                </td>
                                <td class="text-right">
                                    <strong style="color: var(--primary-color);">
                                        <?php echo formatRupiah($item['biaya_bahan']); ?>
                                    </strong>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr style="background-color: var(--light-color); font-weight: bold;">
                                <td colspan="3" class="text-right">TOTAL HPP:</td>
                                <td class="text-right" style="color: var(--danger-color); font-size: 16px;">
                                    <?php echo formatRupiah($menu['harga_modal']); ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center" style="padding: 40px 20px; color: #6b7280;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 48px; margin-bottom: 15px; opacity: 0.3;"></i>
                    <p>Belum ada resep untuk menu ini</p>
                    <a href="index.php?page=resep_menu&id=<?php echo $menu['id']; ?>" class="btn btn-success">
                        <i class="fas fa-plus"></i> Tambah Resep
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
@media (max-width: 768px) {
    div[style*="grid-template-columns: 1fr 2fr"],
    div[style*="grid-template-columns: 1fr 1fr 1fr"] {
        grid-template-columns: 1fr !important;
    }
}
</style>