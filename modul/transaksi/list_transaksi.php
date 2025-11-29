<?php
/**
 * ============================================
 * LIST TRANSAKSI PENJUALAN
 * ============================================
 */

// Filter
$filter_tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');
$filter_metode = isset($_GET['metode']) ? $_GET['metode'] : '';

// Query transaksi dengan filter
$query = "SELECT 
    t.*,
    u.nama_lengkap as kasir
FROM transaksi_penjualan t
JOIN users u ON t.user_id = u.id
WHERE DATE(t.tanggal_transaksi) = '$filter_tanggal'";

if (!empty($filter_metode)) {
    $query .= " AND t.metode_pembayaran = '" . escape($filter_metode) . "'";
}

$query .= " ORDER BY t.tanggal_transaksi DESC";
$transaksi_list = fetchAll($query);

// Hitung statistik
$total_transaksi = count($transaksi_list);
$total_pendapatan = 0;
$total_keuntungan = 0;

foreach ($transaksi_list as $t) {
    $total_pendapatan += $t['total_harga'];
    $total_keuntungan += $t['total_keuntungan'];
}
?>

<!-- Page Header -->
<div class="flex-between" style="margin-bottom: 20px;">
    <div>
        <h2 style="margin-bottom: 5px;">Riwayat Transaksi</h2>
        <p style="color: #6b7280;">Daftar transaksi penjualan</p>
    </div>
    <a href="index.php?page=buat_transaksi" class="btn btn-primary">
        <i class="fas fa-plus"></i> Transaksi Baru
    </a>
</div>

<!-- Filter -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-body">
        <form method="GET" action="index.php" style="display: flex; gap: 15px; align-items: end;">
            <input type="hidden" name="page" value="list_transaksi">
            
            <div class="form-group" style="flex: 1; margin: 0;">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="<?php echo $filter_tanggal; ?>">
            </div>
            
            <div class="form-group" style="width: 200px; margin: 0;">
                <label class="form-label">Metode Pembayaran</label>
                <select name="metode" class="form-control">
                    <option value="">Semua Metode</option>
                    <option value="tunai" <?php echo $filter_metode == 'tunai' ? 'selected' : ''; ?>>Tunai</option>
                    <option value="debit" <?php echo $filter_metode == 'debit' ? 'selected' : ''; ?>>Debit</option>
                    <option value="qris" <?php echo $filter_metode == 'qris' ? 'selected' : ''; ?>>QRIS</option>
                    <option value="transfer" <?php echo $filter_metode == 'transfer' ? 'selected' : ''; ?>>Transfer</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-filter"></i> Filter
            </button>
            
            <a href="index.php?page=list_transaksi" class="btn btn-secondary">
                <i class="fas fa-redo"></i> Reset
            </a>
        </form>
    </div>
</div>

<!-- Stats -->
<div class="stats-grid" style="margin-bottom: 20px;">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-receipt"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $total_transaksi; ?></h3>
            <p>Total Transaksi</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-money-bill-wave"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo formatRupiah($total_pendapatan); ?></h3>
            <p>Total Pendapatan</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-chart-line"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo formatRupiah($total_keuntungan); ?></h3>
            <p>Total Keuntungan</p>
        </div>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-list"></i> Daftar Transaksi - <?php echo formatTanggal($filter_tanggal); ?>
    </div>
    <div class="card-body">
        <?php if (count($transaksi_list) > 0): ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">No. Transaksi</th>
                        <th width="12%">Tanggal/Waktu</th>
                        <th width="12%">Kasir</th>
                        <th width="13%" class="text-right">Total</th>
                        <th width="13%" class="text-right">Keuntungan</th>
                        <th width="10%">Pembayaran</th>
                        <th width="10%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($transaksi_list as $trx): 
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($trx['no_transaksi']); ?></strong>
                        </td>
                        <td>
                            <?php echo date('d/m/Y', strtotime($trx['tanggal_transaksi'])); ?>
                            <br>
                            <small style="color: #6b7280;"><?php echo date('H:i', strtotime($trx['tanggal_transaksi'])); ?> WIB</small>
                        </td>
                        <td>
                            <i class="fas fa-user" style="color: #6b7280;"></i>
                            <?php echo htmlspecialchars($trx['kasir']); ?>
                        </td>
                        <td class="text-right">
                            <strong style="color: var(--secondary-color);">
                                <?php echo formatRupiah($trx['total_harga']); ?>
                            </strong>
                        </td>
                        <td class="text-right">
                            <strong style="color: var(--primary-color);">
                                <?php echo formatRupiah($trx['total_keuntungan']); ?>
                            </strong>
                        </td>
                        <td>
                            <?php 
                            $badge_color = '';
                            switch($trx['metode_pembayaran']) {
                                case 'tunai': $badge_color = 'success'; break;
                                case 'debit': $badge_color = 'primary'; break;
                                case 'qris': $badge_color = 'warning'; break;
                                case 'transfer': $badge_color = 'secondary'; break;
                            }
                            ?>
                            <span class="badge badge-<?php echo $badge_color; ?>" style="text-transform: capitalize;">
                                <?php echo $trx['metode_pembayaran']; ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="index.php?page=detail_transaksi&id=<?php echo $trx['id']; ?>" 
                               class="btn btn-sm btn-primary" 
                               title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="index.php?page=struk_transaksi&id=<?php echo $trx['id']; ?>" 
                               class="btn btn-sm btn-secondary" 
                               title="Cetak Struk"
                               target="_blank">
                                <i class="fas fa-print"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="background-color: var(--light-color); font-weight: bold;">
                        <td colspan="4" class="text-right">TOTAL:</td>
                        <td class="text-right" style="color: var(--secondary-color); font-size: 16px;">
                            <?php echo formatRupiah($total_pendapatan); ?>
                        </td>
                        <td class="text-right" style="color: var(--primary-color); font-size: 16px;">
                            <?php echo formatRupiah($total_keuntungan); ?>
                        </td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <?php else: ?>
        <div class="text-center" style="padding: 60px 20px; color: #6b7280;">
            <i class="fas fa-inbox" style="font-size: 64px; margin-bottom: 20px; opacity: 0.3;"></i>
            <h3>Tidak Ada Transaksi</h3>
            <p style="margin: 15px 0;">
                Belum ada transaksi pada tanggal <?php echo formatTanggal($filter_tanggal); ?>
            </p>
            <a href="index.php?page=buat_transaksi" class="btn btn-primary">
                <i class="fas fa-plus"></i> Buat Transaksi
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
@media (max-width: 768px) {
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