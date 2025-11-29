<?php
/**
 * ============================================
 * LAPORAN BULANAN
 * ============================================
 */

// Filter bulan
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('Y-m');
list($tahun, $bln) = explode('-', $bulan);

// Query statistik bulanan
$query_bulanan = "SELECT 
    COUNT(*) as total_transaksi,
    COALESCE(SUM(total_harga), 0) as total_pendapatan,
    COALESCE(SUM(total_modal), 0) as total_modal,
    COALESCE(SUM(total_keuntungan), 0) as total_keuntungan
FROM transaksi_penjualan 
WHERE DATE_FORMAT(tanggal_transaksi, '%Y-%m') = '$bulan'";
$stat = fetchOne($query_bulanan);

// Query per hari dalam bulan
$query_per_hari = "SELECT 
    DATE(tanggal_transaksi) as tanggal,
    COUNT(*) as jumlah_transaksi,
    SUM(total_harga) as total_pendapatan,
    SUM(total_keuntungan) as total_keuntungan
FROM transaksi_penjualan 
WHERE DATE_FORMAT(tanggal_transaksi, '%Y-%m') = '$bulan'
GROUP BY DATE(tanggal_transaksi)
ORDER BY tanggal ASC";
$data_per_hari = fetchAll($query_per_hari);

// Query menu terlaris bulan ini
$query_menu = "SELECT 
    m.nama_menu,
    k.nama_kategori,
    SUM(dt.jumlah) as total_terjual,
    SUM(dt.subtotal) as total_pendapatan
FROM detail_transaksi dt
JOIN menu_makanan m ON dt.menu_id = m.id
JOIN kategori_menu k ON m.kategori_id = k.id
JOIN transaksi_penjualan t ON dt.transaksi_id = t.id
WHERE DATE_FORMAT(t.tanggal_transaksi, '%Y-%m') = '$bulan'
GROUP BY dt.menu_id
ORDER BY total_terjual DESC
LIMIT 10";
$menu_terlaris = fetchAll($query_menu);

// Nama bulan Indonesia
$nama_bulan = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];
?>

<!-- Page Header -->
<div class="flex-between" style="margin-bottom: 20px;">
    <div>
        <h2 style="margin-bottom: 5px;">Laporan Bulanan</h2>
        <p style="color: #6b7280;">Ringkasan penjualan per bulan</p>
    </div>
    <button onclick="window.print()" class="btn btn-primary no-print">
        <i class="fas fa-print"></i> Cetak Laporan
    </button>
</div>

<!-- Filter -->
<div class="card no-print" style="margin-bottom: 20px;">
    <div class="card-body">
        <form method="GET" action="index.php" style="display: flex; gap: 15px; align-items: end;">
            <input type="hidden" name="page" value="laporan_bulanan">
            
            <div class="form-group" style="flex: 1; margin: 0;">
                <label class="form-label">Pilih Bulan</label>
                <input type="month" name="bulan" class="form-control" value="<?php echo $bulan; ?>" required>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i> Tampilkan
            </button>
            
            <a href="index.php?page=laporan_bulanan" class="btn btn-secondary">
                <i class="fas fa-redo"></i> Bulan Ini
            </a>
        </form>
    </div>
</div>

<!-- Header untuk Print -->
<div style="text-align: center; margin-bottom: 30px; display: none;" class="print-only">
    <h1 style="margin-bottom: 5px;">RUMAH MAKAN</h1>
    <p style="margin-bottom: 15px;">Laporan Penjualan Bulanan</p>
    <p style="font-weight: bold;"><?php echo $nama_bulan[$bln] . ' ' . $tahun; ?></p>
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

<!-- Tabel Per Hari -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-header">
        <i class="fas fa-calendar-alt"></i> Rincian Per Hari - <?php echo $nama_bulan[$bln] . ' ' . $tahun; ?>
    </div>
    <div class="card-body">
        <?php if (count($data_per_hari) > 0): ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th width="10%">No</th>
                        <th width="20%">Tanggal</th>
                        <th width="15%" class="text-center">Transaksi</th>
                        <th width="25%" class="text-right">Pendapatan</th>
                        <th width="25%" class="text-right">Keuntungan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($data_per_hari as $hari): 
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td>
                            <strong><?php echo date('d', strtotime($hari['tanggal'])); ?></strong>
                            <?php echo date('l', strtotime($hari['tanggal'])); ?>
                        </td>
                        <td class="text-center">
                            <strong><?php echo $hari['jumlah_transaksi']; ?></strong>
                        </td>
                        <td class="text-right">
                            <strong style="color: var(--secondary-color);">
                                <?php echo formatRupiah($hari['total_pendapatan']); ?>
                            </strong>
                        </td>
                        <td class="text-right">
                            <strong style="color: var(--primary-color);">
                                <?php echo formatRupiah($hari['total_keuntungan']); ?>
                            </strong>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="background-color: var(--light-color); font-weight: bold;">
                        <td colspan="2" class="text-right">TOTAL:</td>
                        <td class="text-center"><?php echo $stat['total_transaksi']; ?></td>
                        <td class="text-right" style="color: var(--secondary-color); font-size: 16px;">
                            <?php echo formatRupiah($stat['total_pendapatan']); ?>
                        </td>
                        <td class="text-right" style="color: var(--primary-color); font-size: 16px;">
                            <?php echo formatRupiah($stat['total_keuntungan']); ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <?php else: ?>
        <div class="text-center" style="padding: 40px 20px; color: #6b7280;">
            <i class="fas fa-info-circle" style="font-size: 48px; margin-bottom: 15px; opacity: 0.3;"></i>
            <p>Belum ada data penjualan</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Menu Terlaris -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-fire"></i> Menu Terlaris Bulan Ini (Top 10)
    </div>
    <div class="card-body">
        <?php if (count($menu_terlaris) > 0): ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="35%">Menu</th>
                        <th width="20%">Kategori</th>
                        <th width="15%" class="text-center">Total Terjual</th>
                        <th width="25%" class="text-right">Total Pendapatan</th>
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
                        <td class="text-right">
                            <strong style="color: var(--primary-color);">
                                <?php echo formatRupiah($menu['total_pendapatan']); ?>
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
        margin-bottom: 20px;
    }
}
</style>