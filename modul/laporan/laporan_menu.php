<?php
/**
 * ============================================
 * LAPORAN MENU TERLARIS
 * ============================================
 */

// Filter periode
$periode = isset($_GET['periode']) ? $_GET['periode'] : '30'; // Default 30 hari

// Tentukan tanggal mulai
$tanggal_akhir = date('Y-m-d');
switch($periode) {
    case '7':
        $tanggal_mulai = date('Y-m-d', strtotime('-7 days'));
        $label_periode = '7 Hari Terakhir';
        break;
    case '30':
        $tanggal_mulai = date('Y-m-d', strtotime('-30 days'));
        $label_periode = '30 Hari Terakhir';
        break;
    case '90':
        $tanggal_mulai = date('Y-m-d', strtotime('-90 days'));
        $label_periode = '90 Hari Terakhir';
        break;
    case 'bulan_ini':
        $tanggal_mulai = date('Y-m-01');
        $label_periode = 'Bulan Ini';
        break;
    default:
        $tanggal_mulai = date('Y-m-d', strtotime('-30 days'));
        $label_periode = '30 Hari Terakhir';
}

// Query menu terlaris
$query_terlaris = "SELECT 
    m.nama_menu,
    m.kode_menu,
    m.harga_jual,
    m.harga_modal,
    m.margin_keuntungan,
    k.nama_kategori,
    SUM(dt.jumlah) as total_terjual,
    SUM(dt.subtotal) as total_pendapatan,
    SUM(dt.subtotal - dt.subtotal_modal) as total_keuntungan,
    COUNT(DISTINCT dt.transaksi_id) as jumlah_transaksi
FROM detail_transaksi dt
JOIN menu_makanan m ON dt.menu_id = m.id
JOIN kategori_menu k ON m.kategori_id = k.id
JOIN transaksi_penjualan t ON dt.transaksi_id = t.id
WHERE DATE(t.tanggal_transaksi) BETWEEN '$tanggal_mulai' AND '$tanggal_akhir'
GROUP BY dt.menu_id
ORDER BY total_terjual DESC";
$menu_terlaris = fetchAll($query_terlaris);

// Query penjualan per kategori
$query_kategori = "SELECT 
    k.nama_kategori,
    SUM(dt.jumlah) as total_terjual,
    SUM(dt.subtotal) as total_pendapatan,
    COUNT(DISTINCT m.id) as jumlah_menu
FROM detail_transaksi dt
JOIN menu_makanan m ON dt.menu_id = m.id
JOIN kategori_menu k ON m.kategori_id = k.id
JOIN transaksi_penjualan t ON dt.transaksi_id = t.id
WHERE DATE(t.tanggal_transaksi) BETWEEN '$tanggal_mulai' AND '$tanggal_akhir'
GROUP BY k.id
ORDER BY total_pendapatan DESC";
$kategori_list = fetchAll($query_kategori);

// Menu dengan keuntungan tertinggi
$query_keuntungan = "SELECT 
    m.nama_menu,
    k.nama_kategori,
    SUM(dt.jumlah) as total_terjual,
    SUM(dt.subtotal - dt.subtotal_modal) as total_keuntungan
FROM detail_transaksi dt
JOIN menu_makanan m ON dt.menu_id = m.id
JOIN kategori_menu k ON m.kategori_id = k.id
JOIN transaksi_penjualan t ON dt.transaksi_id = t.id
WHERE DATE(t.tanggal_transaksi) BETWEEN '$tanggal_mulai' AND '$tanggal_akhir'
GROUP BY dt.menu_id
ORDER BY total_keuntungan DESC
LIMIT 10";
$menu_keuntungan = fetchAll($query_keuntungan);

// Hitung statistik
$total_menu_terjual = 0;
$total_pendapatan_menu = 0;
$total_keuntungan_menu = 0;

foreach ($menu_terlaris as $menu) {
    $total_menu_terjual += $menu['total_terjual'];
    $total_pendapatan_menu += $menu['total_pendapatan'];
    $total_keuntungan_menu += $menu['total_keuntungan'];
}
?>

<!-- Page Header -->
<div class="flex-between" style="margin-bottom: 20px;">
    <div>
        <h2 style="margin-bottom: 5px;">Laporan Menu Terlaris</h2>
        <p style="color: #6b7280;">Analisis penjualan menu</p>
    </div>
    <button onclick="window.print()" class="btn btn-primary no-print">
        <i class="fas fa-print"></i> Cetak Laporan
    </button>
</div>

<!-- Filter -->
<div class="card no-print" style="margin-bottom: 20px;">
    <div class="card-body">
        <form method="GET" action="index.php" style="display: flex; gap: 15px; align-items: end;">
            <input type="hidden" name="page" value="laporan_menu">
            
            <div class="form-group" style="flex: 1; margin: 0;">
                <label class="form-label">Periode</label>
                <select name="periode" class="form-control">
                    <option value="7" <?php echo $periode == '7' ? 'selected' : ''; ?>>7 Hari Terakhir</option>
                    <option value="30" <?php echo $periode == '30' ? 'selected' : ''; ?>>30 Hari Terakhir</option>
                    <option value="90" <?php echo $periode == '90' ? 'selected' : ''; ?>>90 Hari Terakhir</option>
                    <option value="bulan_ini" <?php echo $periode == 'bulan_ini' ? 'selected' : ''; ?>>Bulan Ini</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i> Tampilkan
            </button>
        </form>
    </div>
</div>

<!-- Header untuk Print -->
<div style="text-align: center; margin-bottom: 30px; display: none;" class="print-only">
    <h1 style="margin-bottom: 5px;">RUMAH MAKAN</h1>
    <p style="margin-bottom: 15px;">Laporan Menu Terlaris</p>
    <p style="font-weight: bold;">Periode: <?php echo $label_periode; ?></p>
</div>

<!-- Stats Cards -->
<div class="stats-grid" style="margin-bottom: 20px;">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-utensils"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $total_menu_terjual; ?></h3>
            <p>Total Item Terjual</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-money-bill-wave"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo formatRupiah($total_pendapatan_menu); ?></h3>
            <p>Total Pendapatan</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-chart-line"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo formatRupiah($total_keuntungan_menu); ?></h3>
            <p>Total Keuntungan</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon danger">
            <i class="fas fa-tags"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo count($menu_terlaris); ?></h3>
            <p>Jenis Menu Terjual</p>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 20px;">
    <!-- Menu Terlaris -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-fire"></i> Menu Terlaris - <?php echo $label_periode; ?>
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
                            <td>
                                <strong><?php echo htmlspecialchars($menu['nama_menu']); ?></strong>
                                <br>
                                <small style="color: #6b7280;"><?php echo $menu['kode_menu']; ?></small>
                            </td>
                            <td>
                                <span class="badge badge-primary">
                                    <?php echo htmlspecialchars($menu['nama_kategori']); ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <strong><?php echo $menu['total_terjual']; ?>x</strong>
                            </td>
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
                <p>Belum ada data penjualan</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Penjualan Per Kategori -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-chart-pie"></i> Per Kategori
        </div>
        <div class="card-body">
            <?php if (count($kategori_list) > 0): ?>
            <div style="display: flex; flex-direction: column; gap: 15px;">
                <?php foreach ($kategori_list as $kat): 
                    $persentase = ($kat['total_pendapatan'] / $total_pendapatan_menu) * 100;
                ?>
                <div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                        <strong style="font-size: 14px;"><?php echo htmlspecialchars($kat['nama_kategori']); ?></strong>
                        <span style="font-size: 12px; color: #6b7280;"><?php echo number_format($persentase, 1); ?>%</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 12px; color: #6b7280;">
                        <span><?php echo $kat['total_terjual']; ?> item</span>
                        <span><?php echo formatRupiah($kat['total_pendapatan']); ?></span>
                    </div>
                    <div style="height: 8px; background-color: var(--light-color); border-radius: 4px; overflow: hidden;">
                        <div style="height: 100%; background-color: var(--primary-color); width: <?php echo $persentase; ?>%;"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <p class="text-center" style="padding: 20px; color: #6b7280;">Belum ada data</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Menu dengan Keuntungan Tertinggi -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-trophy"></i> Menu dengan Keuntungan Tertinggi (Top 10)
    </div>
    <div class="card-body">
        <?php if (count($menu_keuntungan) > 0): ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th width="5%">Rank</th>
                        <th width="35%">Menu</th>
                        <th width="20%">Kategori</th>
                        <th width="15%" class="text-center">Terjual</th>
                        <th width="25%" class="text-right">Total Keuntungan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $rank = 1;
                    foreach ($menu_keuntungan as $menu): 
                    ?>
                    <tr>
                        <td>
                            <?php if ($rank <= 3): ?>
                                <span style="font-size: 20px;">
                                    <?php 
                                    if ($rank == 1) echo '🥇';
                                    elseif ($rank == 2) echo '🥈';
                                    elseif ($rank == 3) echo '🥉';
                                    ?>
                                </span>
                            <?php else: ?>
                                <strong><?php echo $rank; ?></strong>
                            <?php endif; ?>
                        </td>
                        <td><strong><?php echo htmlspecialchars($menu['nama_menu']); ?></strong></td>
                        <td>
                            <span class="badge badge-primary">
                                <?php echo htmlspecialchars($menu['nama_kategori']); ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <strong><?php echo $menu['total_terjual']; ?>x</strong>
                        </td>
                        <td class="text-right">
                            <strong style="color: var(--primary-color); font-size: 16px;">
                                <?php echo formatRupiah($menu['total_keuntungan']); ?>
                            </strong>
                        </td>
                    </tr>
                    <?php 
                    $rank++;
                    endforeach; 
                    ?>
                </tbody>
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

@media (max-width: 768px) {
    div[style*="grid-template-columns: 2fr 1fr"] {
        grid-template-columns: 1fr !important;
    }
}
</style>