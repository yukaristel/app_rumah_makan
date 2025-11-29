<?php
/**
 * ============================================
 * HISTORY PEMBELIAN BAHAN
 * ============================================
 */

// Filter
$filter_bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('Y-m');
$filter_bahan = isset($_GET['bahan_id']) ? (int)$_GET['bahan_id'] : 0;

// Query history dengan filter
$query = "SELECT 
    pb.*,
    bb.kode_bahan,
    bb.nama_bahan,
    bb.satuan,
    u.nama_lengkap as pembeli
FROM pembelian_bahan pb
JOIN bahan_baku bb ON pb.bahan_id = bb.id
JOIN users u ON pb.user_id = u.id
WHERE 1=1";

if (!empty($filter_bulan)) {
    $query .= " AND DATE_FORMAT(pb.tanggal_beli, '%Y-%m') = '" . escape($filter_bulan) . "'";
}

if ($filter_bahan > 0) {
    $query .= " AND pb.bahan_id = $filter_bahan";
}

$query .= " ORDER BY pb.tanggal_beli DESC, pb.created_at DESC";
$history = fetchAll($query);

// Hitung total pembelian
$total_pembelian = 0;
foreach ($history as $h) {
    $total_pembelian += $h['total_harga'];
}

// Ambil daftar bahan untuk filter
$list_bahan = fetchAll("SELECT id, kode_bahan, nama_bahan FROM bahan_baku ORDER BY nama_bahan ASC");
?>

<!-- Page Header -->
<div class="flex-between" style="margin-bottom: 20px;">
    <div>
        <h2 style="margin-bottom: 5px;">History Pembelian Bahan</h2>
        <p style="color: #6b7280;">Riwayat pembelian bahan baku</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="index.php?page=pembelian_bahan" class="btn btn-primary">
            <i class="fas fa-plus"></i> Pembelian Baru
        </a>
        <a href="index.php?page=list_bahan" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<!-- Filter -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-body">
        <form method="GET" action="index.php" style="display: flex; gap: 15px; align-items: end;">
            <input type="hidden" name="page" value="history_pembelian">
            
            <div class="form-group" style="flex: 1; margin: 0;">
                <label class="form-label">Filter Bulan</label>
                <input type="month" name="bulan" class="form-control" value="<?php echo $filter_bulan; ?>">
            </div>
            
            <div class="form-group" style="flex: 1; margin: 0;">
                <label class="form-label">Filter Bahan</label>
                <select name="bahan_id" class="form-control">
                    <option value="0">Semua Bahan</option>
                    <?php foreach ($list_bahan as $bahan): ?>
                    <option value="<?php echo $bahan['id']; ?>" <?php echo $filter_bahan == $bahan['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($bahan['nama_bahan']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-filter"></i> Filter
            </button>
            
            <a href="index.php?page=history_pembelian" class="btn btn-secondary">
                <i class="fas fa-redo"></i> Reset
            </a>
        </form>
    </div>
</div>

<!-- Stats -->
<div class="stats-grid" style="margin-bottom: 20px;">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-shopping-cart"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo count($history); ?></h3>
            <p>Total Transaksi Pembelian</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-money-bill-wave"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo formatRupiah($total_pembelian); ?></h3>
            <p>Total Nilai Pembelian</p>
        </div>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-history"></i> Riwayat Pembelian (<?php echo count($history); ?> transaksi)
    </div>
    <div class="card-body">
        <?php if (count($history) > 0): ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="12%">Tanggal</th>
                        <th width="18%">Bahan</th>
                        <th width="10%" class="text-right">Jumlah</th>
                        <th width="12%" class="text-right">Harga/Satuan</th>
                        <th width="13%" class="text-right">Total</th>
                        <th width="15%">Supplier</th>
                        <th width="15%">Dibeli Oleh</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($history as $item): 
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td>
                            <strong><?php echo date('d/m/Y', strtotime($item['tanggal_beli'])); ?></strong>
                            <br>
                            <small style="color: #6b7280;"><?php echo date('H:i', strtotime($item['created_at'])); ?></small>
                        </td>
                        <td>
                            <strong><?php echo htmlspecialchars($item['nama_bahan']); ?></strong>
                            <br>
                            <small style="color: #6b7280;"><?php echo $item['kode_bahan']; ?></small>
                        </td>
                        <td class="text-right">
                            <strong style="color: var(--primary-color);">
                                <?php echo number_format($item['jumlah_beli'], 2); ?>
                            </strong>
                            <small><?php echo $item['satuan']; ?></small>
                        </td>
                        <td class="text-right">
                            <?php echo formatRupiah($item['harga_beli_satuan']); ?>
                        </td>
                        <td class="text-right">
                            <strong style="color: var(--secondary-color);">
                                <?php echo formatRupiah($item['total_harga']); ?>
                            </strong>
                        </td>
                        <td>
                            <?php echo $item['supplier'] ? htmlspecialchars($item['supplier']) : '<em style="color: #6b7280;">-</em>'; ?>
                        </td>
                        <td>
                            <i class="fas fa-user" style="color: #6b7280;"></i>
                            <?php echo htmlspecialchars($item['pembeli']); ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="background-color: var(--light-color); font-weight: bold;">
                        <td colspan="5" class="text-right">TOTAL PEMBELIAN:</td>
                        <td class="text-right" style="color: var(--primary-color); font-size: 16px;">
                            <?php echo formatRupiah($total_pembelian); ?>
                        </td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <?php else: ?>
        <div class="text-center" style="padding: 60px 20px; color: #6b7280;">
            <i class="fas fa-inbox" style="font-size: 64px; margin-bottom: 20px; opacity: 0.3;"></i>
            <h3>Belum Ada History Pembelian</h3>
            <p style="margin: 15px 0;">
                <?php if (!empty($filter_bulan) || $filter_bahan > 0): ?>
                    Tidak ada data pembelian dengan filter yang dipilih
                <?php else: ?>
                    Mulai lakukan pembelian bahan pertama Anda
                <?php endif; ?>
            </p>
            <a href="index.php?page=pembelian_bahan" class="btn btn-primary">
                <i class="fas fa-plus"></i> Pembelian Baru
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