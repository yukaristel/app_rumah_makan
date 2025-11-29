<?php
/**
 * ============================================
 * KELOLA RESEP MENU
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
?>

<!-- Page Header -->
<div class="flex-between" style="margin-bottom: 20px;">
    <div>
        <h2 style="margin-bottom: 5px;">Kelola Resep Menu</h2>
        <p style="color: #6b7280;">Menu: <strong><?php echo htmlspecialchars($menu['nama_menu']); ?></strong></p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="index.php?page=tambah_resep&menu_id=<?php echo $menu['id']; ?>" class="btn btn-success">
            <i class="fas fa-plus"></i> Tambah Bahan
        </a>
        <a href="index.php?page=detail_menu&id=<?php echo $menu['id']; ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<!-- Info Menu -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-body">
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
            <div>
                <div style="font-size: 12px; color: #6b7280; margin-bottom: 5px;">Kategori</div>
                <span class="badge badge-primary"><?php echo htmlspecialchars($menu['nama_kategori']); ?></span>
            </div>
            <div>
                <div style="font-size: 12px; color: #6b7280; margin-bottom: 5px;">Harga Modal (HPP)</div>
                <div style="font-weight: bold; color: var(--danger-color);">
                    <?php echo formatRupiah($menu['harga_modal']); ?>
                </div>
            </div>
            <div>
                <div style="font-size: 12px; color: #6b7280; margin-bottom: 5px;">Harga Jual</div>
                <div style="font-weight: bold; color: var(--secondary-color);">
                    <?php echo formatRupiah($menu['harga_jual']); ?>
                </div>
            </div>
            <div>
                <div style="font-size: 12px; color: #6b7280; margin-bottom: 5px;">Margin</div>
                <div style="font-weight: bold; color: var(--primary-color);">
                    <?php echo formatRupiah($menu['margin_keuntungan']); ?>
                    <?php 
                    $persen = $menu['harga_jual'] > 0 ? ($menu['margin_keuntungan'] / $menu['harga_jual']) * 100 : 0;
                    ?>
                    <small>(<?php echo number_format($persen, 1); ?>%)</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Resep -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-list"></i> Daftar Bahan (<?php echo count($resep); ?> items)
    </div>
    <div class="card-body">
        <?php if (count($resep) > 0): ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Kode Bahan</th>
                        <th width="25%">Nama Bahan</th>
                        <th width="12%" class="text-right">Jumlah</th>
                        <th width="10%">Satuan</th>
                        <th width="15%" class="text-right">Harga/Satuan</th>
                        <th width="13%" class="text-right">Biaya</th>
                        <th width="5%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($resep as $item): 
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><strong><?php echo htmlspecialchars($item['kode_bahan']); ?></strong></td>
                        <td><?php echo htmlspecialchars($item['nama_bahan']); ?></td>
                        <td class="text-right">
                            <strong><?php echo number_format($item['jumlah_bahan'], 2); ?></strong>
                        </td>
                        <td>
                            <span class="badge badge-secondary"><?php echo strtoupper($item['satuan']); ?></span>
                        </td>
                        <td class="text-right">
                            <?php echo formatRupiah($item['harga_beli_per_satuan']); ?>
                        </td>
                        <td class="text-right">
                            <strong style="color: var(--primary-color);">
                                <?php echo formatRupiah($item['biaya_bahan']); ?>
                            </strong>
                        </td>
                        <td class="text-center">
                            <a href="config/resep_proses.php?action=delete&id=<?php echo $item['id']; ?>&menu_id=<?php echo $menu['id']; ?>" 
                               class="btn btn-sm btn-danger" 
                               title="Hapus"
                               onclick="return confirmDelete('Apakah Anda yakin ingin menghapus bahan <?php echo htmlspecialchars($item['nama_bahan']); ?> dari resep?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="background-color: var(--light-color); font-weight: bold;">
                        <td colspan="6" class="text-right">TOTAL HARGA MODAL (HPP):</td>
                        <td class="text-right" style="color: var(--danger-color); font-size: 16px;">
                            <?php echo formatRupiah($menu['harga_modal']); ?>
                        </td>
                        <td></td>
                    </tr>
                    <tr style="font-weight: bold;">
                        <td colspan="6" class="text-right">HARGA JUAL:</td>
                        <td class="text-right" style="color: var(--secondary-color); font-size: 16px;">
                            <?php echo formatRupiah($menu['harga_jual']); ?>
                        </td>
                        <td></td>
                    </tr>
                    <tr style="background-color: rgba(37, 99, 235, 0.05); font-weight: bold;">
                        <td colspan="6" class="text-right">MARGIN KEUNTUNGAN:</td>
                        <td class="text-right" style="color: var(--primary-color); font-size: 16px;">
                            <?php echo formatRupiah($menu['margin_keuntungan']); ?>
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <!-- Info Box -->
        <div style="margin-top: 20px; padding: 15px; background-color: rgba(37, 99, 235, 0.05); border-left: 4px solid var(--primary-color); border-radius: 6px;">
            <div style="display: flex; gap: 10px; align-items: start;">
                <i class="fas fa-info-circle" style="color: var(--primary-color); margin-top: 3px;"></i>
                <div style="font-size: 13px; color: #6b7280;">
                    <strong style="color: var(--primary-color);">Cara Kerja:</strong>
                    <ul style="margin: 5px 0 0 20px; line-height: 1.8;">
                        <li>HPP (Harga Modal) dihitung otomatis dari total biaya semua bahan</li>
                        <li>Margin = Harga Jual - HPP</li>
                        <li>Persentase Margin = (Margin / Harga Jual) × 100%</li>
                        <li>Jika menghapus/menambah bahan, HPP akan langsung diupdate</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <?php else: ?>
        <div class="text-center" style="padding: 60px 20px; color: #6b7280;">
            <i class="fas fa-exclamation-triangle" style="font-size: 64px; margin-bottom: 20px; opacity: 0.3;"></i>
            <h3>Belum Ada Resep</h3>
            <p style="margin: 15px 0;">Tambahkan bahan-bahan yang dibutuhkan untuk menu ini</p>
            <a href="index.php?page=tambah_resep&menu_id=<?php echo $menu['id']; ?>" class="btn btn-success">
                <i class="fas fa-plus"></i> Tambah Bahan Pertama
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
@media (max-width: 768px) {
    div[style*="grid-template-columns: repeat(4, 1fr)"] {
        grid-template-columns: 1fr 1fr !important;
    }
    
    .table thead {
        display: none;
    }
    
    .table tr {
        display: block;
        margin-bottom: 15px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 10px;
    }
    
    .table td {
        display: block;
        text-align: right;
        border: none;
        padding: 8px 0;
    }
    
    .table td:before {
        content: attr(data-label);
        float: left;
        font-weight: bold;
    }
}
</style>