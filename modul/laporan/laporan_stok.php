<?php
/**
 * ============================================
 * LAPORAN STOK BAHAN BAKU
 * ============================================
 */

// Query semua bahan
$query_bahan = "SELECT * FROM bahan_baku ORDER BY nama_bahan ASC";
$bahan_list = fetchAll($query_bahan);

// Hitung statistik
$total_bahan = count($bahan_list);
$stok_aman = 0;
$stok_rendah = 0;
$stok_kritis = 0;
$total_nilai_stok = 0;

foreach ($bahan_list as $bahan) {
    $nilai = $bahan['stok_tersedia'] * $bahan['harga_beli_per_satuan'];
    $total_nilai_stok += $nilai;
    
    if ($bahan['stok_tersedia'] >= $bahan['stok_minimum']) {
        $stok_aman++;
    } else {
        $persentase = ($bahan['stok_tersedia'] / $bahan['stok_minimum']) * 100;
        if ($persentase < 50) {
            $stok_kritis++;
        } else {
            $stok_rendah++;
        }
    }
}

// Query history pembelian (30 hari terakhir)
$query_pembelian = "SELECT 
    pb.*,
    bb.nama_bahan,
    bb.satuan
FROM pembelian_bahan pb
JOIN bahan_baku bb ON pb.bahan_id = bb.id
WHERE pb.tanggal_beli >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
ORDER BY pb.tanggal_beli DESC
LIMIT 10";
$pembelian_terakhir = fetchAll($query_pembelian);
?>

<!-- Page Header -->
<div class="flex-between" style="margin-bottom: 20px;">
    <div>
        <h2 style="margin-bottom: 5px;">Laporan Stok Bahan Baku</h2>
        <p style="color: #6b7280;">Status stok dan nilai inventori</p>
    </div>
    <button onclick="window.print()" class="btn btn-primary no-print">
        <i class="fas fa-print"></i> Cetak Laporan
    </button>
</div>

<!-- Header untuk Print -->
<div style="text-align: center; margin-bottom: 30px; display: none;" class="print-only">
    <h1 style="margin-bottom: 5px;">RUMAH MAKAN</h1>
    <p style="margin-bottom: 15px;">Laporan Stok Bahan Baku</p>
    <p style="font-weight: bold;">Per Tanggal: <?php echo formatTanggal(date('Y-m-d')); ?></p>
</div>

<!-- Stats Cards -->
<div class="stats-grid" style="margin-bottom: 20px;">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-box"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $total_bahan; ?></h3>
            <p>Total Bahan Baku</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $stok_aman; ?></h3>
            <p>Stok Aman</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $stok_rendah; ?></h3>
            <p>Stok Rendah</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon danger">
            <i class="fas fa-times-circle"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $stok_kritis; ?></h3>
            <p>Stok Kritis</p>
        </div>
    </div>
</div>

<!-- Total Nilai Stok -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-body">
        <div style="text-align: center; padding: 20px;">
            <div style="font-size: 14px; color: #6b7280; margin-bottom: 10px;">Total Nilai Inventori</div>
            <div style="font-size: 32px; font-weight: bold; color: var(--primary-color);">
                <?php echo formatRupiah($total_nilai_stok); ?>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Stok Bahan -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-header">
        <i class="fas fa-list"></i> Daftar Stok Bahan Baku
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="10%">Kode</th>
                        <th width="20%">Nama Bahan</th>
                        <th width="8%">Satuan</th>
                        <th width="12%" class="text-center">Stok</th>
                        <th width="12%" class="text-center">Min</th>
                        <th width="13%" class="text-right">Harga/Satuan</th>
                        <th width="13%" class="text-right">Nilai Stok</th>
                        <th width="7%" class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($bahan_list as $bahan): 
                        $nilai_stok = $bahan['stok_tersedia'] * $bahan['harga_beli_per_satuan'];
                        
                        // Tentukan status
                        $status = 'aman';
                        $badge = 'success';
                        $icon = 'check-circle';
                        
                        if ($bahan['stok_tersedia'] < $bahan['stok_minimum']) {
                            $persentase = ($bahan['stok_tersedia'] / $bahan['stok_minimum']) * 100;
                            if ($persentase < 50) {
                                $status = 'kritis';
                                $badge = 'danger';
                                $icon = 'times-circle';
                            } else {
                                $status = 'rendah';
                                $badge = 'warning';
                                $icon = 'exclamation-triangle';
                            }
                        }
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><strong><?php echo htmlspecialchars($bahan['kode_bahan']); ?></strong></td>
                        <td><?php echo htmlspecialchars($bahan['nama_bahan']); ?></td>
                        <td><span class="badge badge-secondary"><?php echo strtoupper($bahan['satuan']); ?></span></td>
                        <td class="text-center">
                            <strong style="color: <?php echo $status == 'aman' ? 'var(--secondary-color)' : 'var(--danger-color)'; ?>">
                                <?php echo number_format($bahan['stok_tersedia'], 2); ?>
                            </strong>
                        </td>
                        <td class="text-center">
                            <?php echo number_format($bahan['stok_minimum'], 2); ?>
                        </td>
                        <td class="text-right">
                            <?php echo formatRupiah($bahan['harga_beli_per_satuan']); ?>
                        </td>
                        <td class="text-right">
                            <strong style="color: var(--primary-color);">
                                <?php echo formatRupiah($nilai_stok); ?>
                            </strong>
                        </td>
                        <td class="text-center">
                            <span class="badge badge-<?php echo $badge; ?>" title="<?php echo ucfirst($status); ?>">
                                <i class="fas fa-<?php echo $icon; ?>"></i>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="background-color: var(--light-color); font-weight: bold;">
                        <td colspan="7" class="text-right">TOTAL NILAI STOK:</td>
                        <td class="text-right" style="color: var(--primary-color); font-size: 16px;">
                            <?php echo formatRupiah($total_nilai_stok); ?>
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Pembelian Terakhir -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-history"></i> Pembelian Bahan Terakhir (30 Hari)
    </div>
    <div class="card-body">
        <?php if (count($pembelian_terakhir) > 0): ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Bahan</th>
                        <th class="text-right">Jumlah</th>
                        <th class="text-right">Harga/Satuan</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pembelian_terakhir as $pb): ?>
                    <tr>
                        <td><?php echo date('d/m/Y', strtotime($pb['tanggal_beli'])); ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($pb['nama_bahan']); ?></strong>
                            <br>
                            <small style="color: #6b7280;"><?php echo $pb['supplier'] ?: '-'; ?></small>
                        </td>
                        <td class="text-right">
                            <?php echo number_format($pb['jumlah_beli'], 2); ?> 
                            <small><?php echo $pb['satuan']; ?></small>
                        </td>
                        <td class="text-right">
                            <?php echo formatRupiah($pb['harga_beli_satuan']); ?>
                        </td>
                        <td class="text-right">
                            <strong style="color: var(--primary-color);">
                                <?php echo formatRupiah($pb['total_harga']); ?>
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
            <p>Belum ada pembelian dalam 30 hari terakhir</p>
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