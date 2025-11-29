<?php
/**
 * ============================================
 * DASHBOARD PAGE
 * ============================================
 * Menampilkan ringkasan data dan statistik
 */

// Ambil tanggal hari ini
$today = date('Y-m-d');
$current_month = date('Y-m');

// ========================================
// 1. STATISTIK MENU
// ========================================
$query_total_menu = "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'tersedia' THEN 1 ELSE 0 END) as tersedia,
    SUM(CASE WHEN status = 'habis' THEN 1 ELSE 0 END) as habis,
    SUM(CASE WHEN status = 'tidak_tersedia' THEN 1 ELSE 0 END) as tidak_tersedia
FROM menu_makanan";
$stat_menu = fetchOne($query_total_menu);

// ========================================
// 2. STATISTIK TRANSAKSI HARI INI
// ========================================
$query_transaksi_today = "SELECT 
    COUNT(*) as total_transaksi,
    COALESCE(SUM(total_harga), 0) as pendapatan_kotor,
    COALESCE(SUM(total_modal), 0) as total_modal,
    COALESCE(SUM(total_keuntungan), 0) as keuntungan_bersih
FROM transaksi_penjualan 
WHERE DATE(tanggal_transaksi) = '$today'";
$stat_today = fetchOne($query_transaksi_today);

// ========================================
// 3. STATISTIK TRANSAKSI BULAN INI
// ========================================
$query_transaksi_month = "SELECT 
    COUNT(*) as total_transaksi,
    COALESCE(SUM(total_harga), 0) as pendapatan_kotor,
    COALESCE(SUM(total_keuntungan), 0) as keuntungan_bersih
FROM transaksi_penjualan 
WHERE DATE_FORMAT(tanggal_transaksi, '%Y-%m') = '$current_month'";
$stat_month = fetchOne($query_transaksi_month);

// ========================================
// 4. BAHAN BAKU STOK MENIPIS
// ========================================
$query_stok_menipis = "SELECT * FROM bahan_baku 
WHERE stok_tersedia < stok_minimum 
ORDER BY (stok_tersedia / stok_minimum) ASC 
LIMIT 5";
$stok_menipis = fetchAll($query_stok_menipis);

// ========================================
// 5. MENU TERLARIS HARI INI
// ========================================
$query_menu_terlaris = "SELECT 
    m.nama_menu,
    m.harga_jual,
    m.foto_menu,
    k.nama_kategori,
    SUM(dt.jumlah) as total_terjual,
    SUM(dt.subtotal) as total_pendapatan
FROM detail_transaksi dt
JOIN menu_makanan m ON dt.menu_id = m.id
JOIN kategori_menu k ON m.kategori_id = k.id
JOIN transaksi_penjualan t ON dt.transaksi_id = t.id
WHERE DATE(t.tanggal_transaksi) = '$today'
GROUP BY dt.menu_id
ORDER BY total_terjual DESC
LIMIT 5";
$menu_terlaris = fetchAll($query_menu_terlaris);

// ========================================
// 6. TRANSAKSI TERAKHIR
// ========================================
$query_transaksi_terakhir = "SELECT 
    t.*,
    u.nama_lengkap as kasir
FROM transaksi_penjualan t
JOIN users u ON t.user_id = u.id
ORDER BY t.tanggal_transaksi DESC
LIMIT 5";
$transaksi_terakhir = fetchAll($query_transaksi_terakhir);

// ========================================
// 7. METODE PEMBAYARAN HARI INI
// ========================================
$query_payment_method = "SELECT 
    metode_pembayaran,
    COUNT(*) as jumlah,
    SUM(total_harga) as total
FROM transaksi_penjualan 
WHERE DATE(tanggal_transaksi) = '$today'
GROUP BY metode_pembayaran";
$payment_methods = fetchAll($query_payment_method);
?>

<!-- Page Header -->
<div class="flex-between" style="margin-bottom: 30px;">
    <div>
        <h2 style="margin-bottom: 5px;">Dashboard</h2>
        <p style="color: #6b7280;">Selamat datang, <strong><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></strong>!</p>
    </div>
    <div style="color: #6b7280;">
        <i class="fas fa-calendar"></i> <?php echo formatTanggal(date('Y-m-d')); ?>
    </div>
</div>

<!-- Stats Cards - Transaksi Hari Ini -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-receipt"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $stat_today['total_transaksi']; ?></h3>
            <p>Transaksi Hari Ini</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-money-bill-wave"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo formatRupiah($stat_today['pendapatan_kotor']); ?></h3>
            <p>Pendapatan Hari Ini</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-chart-line"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo formatRupiah($stat_today['keuntungan_bersih']); ?></h3>
            <p>Keuntungan Hari Ini</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon danger">
            <i class="fas fa-utensils"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $stat_menu['tersedia']; ?> / <?php echo $stat_menu['total']; ?></h3>
            <p>Menu Tersedia</p>
        </div>
    </div>
</div>

<!-- Stats Bulan Ini -->
<div class="card" style="margin-bottom: 30px;">
    <div class="card-header">
        <i class="fas fa-calendar-alt"></i> Statistik Bulan Ini (<?php echo date('F Y'); ?>)
    </div>
    <div class="card-body">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
            <div>
                <div style="font-size: 12px; color: #6b7280; margin-bottom: 5px;">Total Transaksi</div>
                <div style="font-size: 24px; font-weight: bold; color: var(--primary-color);">
                    <?php echo $stat_month['total_transaksi']; ?>
                </div>
            </div>
            <div>
                <div style="font-size: 12px; color: #6b7280; margin-bottom: 5px;">Pendapatan</div>
                <div style="font-size: 24px; font-weight: bold; color: var(--secondary-color);">
                    <?php echo formatRupiah($stat_month['pendapatan_kotor']); ?>
                </div>
            </div>
            <div>
                <div style="font-size: 12px; color: #6b7280; margin-bottom: 5px;">Keuntungan</div>
                <div style="font-size: 24px; font-weight: bold; color: var(--warning-color);">
                    <?php echo formatRupiah($stat_month['keuntungan_bersih']); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
    <!-- Menu Terlaris Hari Ini -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-fire"></i> Menu Terlaris Hari Ini
        </div>
        <div class="card-body">
            <?php if (count($menu_terlaris) > 0): ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th>Kategori</th>
                            <th class="text-center">Terjual</th>
                            <th class="text-right">Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($menu_terlaris as $menu): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($menu['nama_menu']); ?></strong>
                            </td>
                            <td>
                                <span class="badge badge-primary"><?php echo htmlspecialchars($menu['nama_kategori']); ?></span>
                            </td>
                            <td class="text-center">
                                <strong><?php echo $menu['total_terjual']; ?>x</strong>
                            </td>
                            <td class="text-right">
                                <?php echo formatRupiah($menu['total_pendapatan']); ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="text-center" style="padding: 40px 20px; color: #6b7280;">
                <i class="fas fa-info-circle" style="font-size: 48px; margin-bottom: 15px; opacity: 0.5;"></i>
                <p>Belum ada transaksi hari ini</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Metode Pembayaran -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-credit-card"></i> Metode Pembayaran Hari Ini
        </div>
        <div class="card-body">
            <?php if (count($payment_methods) > 0): ?>
            <div style="display: flex; flex-direction: column; gap: 15px;">
                <?php foreach ($payment_methods as $method): ?>
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px; background-color: var(--light-color); border-radius: 6px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 40px; height: 40px; border-radius: 8px; background-color: var(--primary-color); color: white; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-<?php echo $method['metode_pembayaran'] == 'tunai' ? 'money-bill' : 'credit-card'; ?>"></i>
                        </div>
                        <div>
                            <div style="font-weight: 600; text-transform: capitalize;"><?php echo $method['metode_pembayaran']; ?></div>
                            <div style="font-size: 12px; color: #6b7280;"><?php echo $method['jumlah']; ?> transaksi</div>
                        </div>
                    </div>
                    <div style="font-weight: bold; color: var(--primary-color);">
                        <?php echo formatRupiah($method['total']); ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center" style="padding: 40px 20px; color: #6b7280;">
                <i class="fas fa-info-circle" style="font-size: 48px; margin-bottom: 15px; opacity: 0.5;"></i>
                <p>Belum ada transaksi hari ini</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
    <!-- Bahan Baku Stok Menipis -->
    <div class="card">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
            <span><i class="fas fa-exclamation-triangle"></i> Stok Bahan Menipis</span>
            <a href="index.php?page=list_bahan" class="btn btn-sm btn-primary">Lihat Semua</a>
        </div>
        <div class="card-body">
            <?php if (count($stok_menipis) > 0): ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Bahan</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Min</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stok_menipis as $bahan): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($bahan['nama_bahan']); ?></strong>
                                <br>
                                <small style="color: #6b7280;"><?php echo $bahan['kode_bahan']; ?></small>
                            </td>
                            <td class="text-center">
                                <strong style="color: var(--danger-color);">
                                    <?php echo number_format($bahan['stok_tersedia'], 2); ?>
                                </strong>
                                <small><?php echo $bahan['satuan']; ?></small>
                            </td>
                            <td class="text-center">
                                <?php echo number_format($bahan['stok_minimum'], 2); ?>
                            </td>
                            <td class="text-center">
                                <?php 
                                $persentase = ($bahan['stok_tersedia'] / $bahan['stok_minimum']) * 100;
                                if ($persentase < 50) {
                                    echo '<span class="badge badge-danger">Kritis</span>';
                                } else {
                                    echo '<span class="badge badge-warning">Rendah</span>';
                                }
                                ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="text-center" style="padding: 40px 20px; color: #6b7280;">
                <i class="fas fa-check-circle" style="font-size: 48px; margin-bottom: 15px; color: var(--secondary-color); opacity: 0.5;"></i>
                <p>Semua stok bahan masih aman</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Transaksi Terakhir -->
    <div class="card">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
            <span><i class="fas fa-history"></i> Transaksi Terakhir</span>
            <a href="index.php?page=list_transaksi" class="btn btn-sm btn-primary">Lihat Semua</a>
        </div>
        <div class="card-body">
            <?php if (count($transaksi_terakhir) > 0): ?>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                <?php foreach ($transaksi_terakhir as $trx): ?>
                <div style="padding: 12px; background-color: var(--light-color); border-radius: 6px; border-left: 3px solid var(--primary-color);">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 5px;">
                        <div>
                            <strong><?php echo $trx['no_transaksi']; ?></strong>
                            <br>
                            <small style="color: #6b7280;">
                                <i class="fas fa-user"></i> <?php echo htmlspecialchars($trx['kasir']); ?>
                            </small>
                        </div>
                        <div style="text-align: right;">
                            <strong style="color: var(--primary-color);"><?php echo formatRupiah($trx['total_harga']); ?></strong>
                            <br>
                            <small style="color: #6b7280;"><?php echo date('H:i', strtotime($trx['tanggal_transaksi'])); ?></small>
                        </div>
                    </div>
                    <div style="display: flex; gap: 5px; margin-top: 8px;">
                        <span class="badge badge-secondary" style="text-transform: capitalize;">
                            <?php echo $trx['metode_pembayaran']; ?>
                        </span>
                        <a href="index.php?page=detail_transaksi&id=<?php echo $trx['id']; ?>" class="badge badge-primary" style="cursor: pointer;">
                            <i class="fas fa-eye"></i> Detail
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center" style="padding: 40px 20px; color: #6b7280;">
                <i class="fas fa-info-circle" style="font-size: 48px; margin-bottom: 15px; opacity: 0.5;"></i>
                <p>Belum ada transaksi</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    div[style*="grid-template-columns: 1fr 1fr"] {
        grid-template-columns: 1fr !important;
    }
}
</style>