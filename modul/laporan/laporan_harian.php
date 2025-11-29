<?php
/**
 * ============================================
 * LAPORAN HARIAN
 * ============================================
 */

// Filter tanggal
$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');

// Query transaksi hari ini
$query_transaksi = "SELECT 
    COUNT(*) as total_transaksi,
    COALESCE(SUM(total_harga), 0) as total_pendapatan,
    COALESCE(SUM(total_modal), 0) as total_modal,
    COALESCE(SUM(total_keuntungan), 0) as total_keuntungan
FROM transaksi_penjualan 
WHERE DATE(tanggal_transaksi) = '$tanggal'";
$stat = fetchOne($query_transaksi);

// Query metode pembayaran
$query_metode = "SELECT 
    metode_pembayaran,
    COUNT(*) as jumlah,
    SUM(total_harga) as total
FROM transaksi_penjualan 
WHERE DATE(tanggal_transaksi) = '$tanggal'
GROUP BY metode_pembayaran
ORDER BY total DESC";
$metode_list = fetchAll($query_metode);

// Query menu terlaris
$query_terlaris = "SELECT 
    m.nama_menu,
    m.harga_jual,
    k.nama_kategori,
    SUM(dt.jumlah) as total_terjual,
    SUM(dt.subtotal) as total_pendapatan,
    SUM(dt.subtotal - dt.subtotal_modal) as total_keuntungan
FROM detail_transaksi dt
JOIN menu_makanan m ON dt.menu_id = m.id
JOIN kategori_menu k ON m.kategori_id = k.id
JOIN transaksi_penjualan t ON dt.transaksi_id = t.id
WHERE DATE(t.tanggal_transaksi) = '$tanggal'
GROUP BY dt.menu_id
ORDER BY total_terjual DESC
LIMIT 10";
$menu_terlaris = fetchAll($query_terlaris);

// Query transaksi per jam
$query_per_jam = "SELECT 
    HOUR(tanggal_transaksi) as jam,
    COUNT(*) as jumlah_transaksi,
    SUM(total_harga) as total
FROM transaksi_penjualan 
WHERE DATE(tanggal_transaksi) = '$tanggal'
GROUP BY HOUR(tanggal_transaksi)
ORDER BY jam ASC";
$transaksi_per_jam = fetchAll($query_per_jam);
?>

<!-- Page Header -->
<div class="flex-between" style="margin-bottom: 20px;">
    <div>
        <h2 style="margin-bottom: 5px;">Laporan Harian</h2>
        <p style="color: #6b7280;">Ringkasan penjualan harian</p>
    </div>
    <button onclick="window.print()" class="btn btn-primary no-print">
        <i class="fas fa-print"></i> Cetak Laporan
    </button>
</div>

<!-- Filter -->
<div class="card no-print" style="margin-bottom: 20px;">
    <div class="card-body">
        <form method="GET" action="index.php" style="display: flex; gap: 15px; align-items: end;">
            <input type="hidden" name="page" value="laporan_harian">
            
            <div class="form-group" style="flex: 1; margin: 0;">
                <label class="form-label">Pilih Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="<?php echo $tanggal; ?>" required>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i> Tampilkan
            </button>
            
            <a href="index.php?page=laporan_harian" class="btn btn-secondary">
                <i class="fas fa-redo"></i> Hari Ini
            </a>
        </form>
    </div>
</div>

<!-- Header Laporan untuk Print -->
<div style="text-align: center; margin-bottom: 30px; display: none;" class="print-only">
    <h1 style="margin-bottom: 5px;">RUMAH MAKAN</h1>
    <p style="margin-bottom: 15px;">Laporan Penjualan Harian</p>
    <p style="font-weight: bold;"><?php echo formatTanggal($tanggal); ?></p>
</div>

<!-- Stats Cards -->
<div class="stats-grid" style="margin-bottom: 20px;">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-receipt"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $stat['total_transaksi']; ?></h3>
            <p>Total Transaksi</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-money-bill-wave"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo formatRupiah($stat['total_pendapatan']); ?></h3>
            <p>Total Pendapatan</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon danger">
            <i class="fas fa-shopping-cart"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo formatRupiah($stat['total_modal']); ?></h3>
            <p>Total Modal</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-chart-line"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo formatRupiah($stat['total_keuntungan']); ?></h3>
            <p>Keuntungan Bersih</p>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
    <!-- Metode Pembayaran -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-credit-card"></i> Metode Pembayaran
        </div>
        <div class="card-body">
            <?php if (count($metode_list) > 0): ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Metode</th>
                            <th class="text-center">Transaksi</th>
                            <th class="text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($metode_list as $metode): ?>
                        <tr>
                            <td style="text-transform: capitalize;">
                                <strong><?php echo $metode['metode_pembayaran']; ?></strong>
                            </td>
                            <td class="text-center"><?php echo $metode['jumlah']; ?>x</td>
                            <td class="text-right">
                                <strong style="color: var(--primary-color);">
                                    <?php echo formatRupiah($metode['total']); ?>
                                </strong>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <p class="text-center" style="padding: 20px; color: #6b7280;">Belum ada transaksi</p>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Transaksi Per Jam -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-clock"></i> Transaksi Per Jam
        </div>
        <div class="card-body">
            <?php if (count($transaksi_per_jam) > 0): ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Jam</th>
                            <th class="text-center">Transaksi</th>
                            <th class="text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transaksi_per_jam as $jam_data): ?>
                        <tr>
                            <td><strong><?php echo str_pad($jam_data['jam'], 2, '0', STR_PAD_LEFT); ?>:00</strong></td>
                            <td class="text-center"><?php echo $jam_data['jumlah_transaksi']; ?>x</td>
                            <td class="text-right">
                                <strong style="color: var(--primary-color);">
                                    <?php echo formatRupiah($jam_data['total']); ?>
                                </strong>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <p class="text-center" style="padding: 20px; color: #6b7280;">Belum ada transaksi</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Menu Terlaris -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-fire"></i> Menu Terlaris (Top 10)
    </div>
    <div class="card-body">
        <?php if (count($menu_terlaris) > 0): ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="25%">Menu</th>
                        <th width="15%">Kategori</th>
                        <th width="10%" class="text-center">Terjual</th>
                        <th width="15%" class="text-right">Harga</th>
                        <th width="15%" class="text-right">Pendapatan</th>
                        <th width="15%" class="text-right">Keuntungan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($menu_terlaris as $menu): 
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><strong><?php echo htmlspecialchars($menu['nama_menu']); ?></strong></td>
                        <td>
                            <span class="badge badge-primary">
                                <?php echo htmlspecialchars($menu['nama_kategori']); ?>
                            </span>
                        </td>
                        <td class="text-center"><strong><?php echo $menu['total_terjual']; ?>x</strong></td>
                        <td class="text-right"><?php echo formatRupiah($menu['harga_jual']); ?></td>
                        <td class="text-right">
                            <strong style="color: var(--secondary-color);">
                                <?php echo formatRupiah($menu['total_pendapatan']); ?>
                            </strong>
                        </td>
                        <td class="text-right">
                            <strong style="color: var(--primary-color);">
                                <?php echo formatRupiah($menu['total_keuntungan']); ?>
                            </strong>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="text-center" style="padding: 40px 20px; color: #6b7280;">
            <i class="fas fa-info-circle" style="font-size: 48px; margin-bottom: 15px; opacity: 0.3;"></i>
            <p>Belum ada data penjualan menu</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
@media print {
    .no-print {
        display: none !important;
    }
    
    .print-only {
        display: block !important;
    }
    
    body {
        padding: 20px;
    }
    
    .card {
        box-shadow: none;
        border: 1px solid #000;
        page-break-inside: avoid;
    }
}

@media (max-width: 768px) {
    div[style*="grid-template-columns: 1fr 1fr"] {
        grid-template-columns: 1fr !important;
    }
}
</style>