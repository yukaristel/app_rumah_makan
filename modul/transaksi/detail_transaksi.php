<?php
/**
 * ============================================
 * DETAIL TRANSAKSI
 * ============================================
 */

// Ambil ID dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    $_SESSION['error'] = 'ID transaksi tidak valid!';
    header('Location: index.php?page=list_transaksi');
    exit();
}

// Ambil data transaksi
$query = "SELECT 
    t.*,
    u.nama_lengkap as kasir
FROM transaksi_penjualan t
JOIN users u ON t.user_id = u.id
WHERE t.id = $id";
$transaksi = fetchOne($query);

if (!$transaksi) {
    $_SESSION['error'] = 'Data transaksi tidak ditemukan!';
    header('Location: index.php?page=list_transaksi');
    exit();
}

// Ambil detail items
$query_detail = "SELECT 
    dt.*,
    m.nama_menu,
    m.kode_menu,
    k.nama_kategori
FROM detail_transaksi dt
JOIN menu_makanan m ON dt.menu_id = m.id
JOIN kategori_menu k ON m.kategori_id = k.id
WHERE dt.transaksi_id = $id
ORDER BY m.nama_menu ASC";
$detail_items = fetchAll($query_detail);
?>

<!-- Page Header -->
<div class="flex-between" style="margin-bottom: 20px;">
    <div>
        <h2 style="margin-bottom: 5px;">Detail Transaksi</h2>
        <p style="color: #6b7280;">No. <?php echo htmlspecialchars($transaksi['no_transaksi']); ?></p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="index.php?page=struk_transaksi&id=<?php echo $transaksi['id']; ?>" 
           class="btn btn-secondary" 
           target="_blank">
            <i class="fas fa-print"></i> Cetak Struk
        </a>
        <a href="index.php?page=list_transaksi" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
    <!-- Kolom Kiri - Info Transaksi -->
    <div>
        <div class="card" style="margin-bottom: 20px;">
            <div class="card-header">
                <i class="fas fa-info-circle"></i> Informasi Transaksi
            </div>
            <div class="card-body">
                <div style="display: grid; gap: 15px;">
                    <div>
                        <div style="font-size: 12px; color: #6b7280; margin-bottom: 5px;">No. Transaksi</div>
                        <div style="font-weight: 600; font-size: 16px;">
                            <?php echo htmlspecialchars($transaksi['no_transaksi']); ?>
                        </div>
                    </div>
                    
                    <div>
                        <div style="font-size: 12px; color: #6b7280; margin-bottom: 5px;">Tanggal & Waktu</div>
                        <div style="font-weight: 600;">
                            <?php echo formatDateTime($transaksi['tanggal_transaksi']); ?>
                        </div>
                    </div>
                    
                    <div>
                        <div style="font-size: 12px; color: #6b7280; margin-bottom: 5px;">Kasir</div>
                        <div style="font-weight: 600;">
                            <i class="fas fa-user" style="color: var(--primary-color);"></i>
                            <?php echo htmlspecialchars($transaksi['kasir']); ?>
                        </div>
                    </div>
                    
                    <div>
                        <div style="font-size: 12px; color: #6b7280; margin-bottom: 5px;">Metode Pembayaran</div>
                        <?php 
                        $badge_color = '';
                        switch($transaksi['metode_pembayaran']) {
                            case 'tunai': $badge_color = 'success'; break;
                            case 'debit': $badge_color = 'primary'; break;
                            case 'qris': $badge_color = 'warning'; break;
                            case 'transfer': $badge_color = 'secondary'; break;
                        }
                        ?>
                        <span class="badge badge-<?php echo $badge_color; ?>" style="text-transform: capitalize; font-size: 14px;">
                            <i class="fas fa-credit-card"></i> <?php echo $transaksi['metode_pembayaran']; ?>
                        </span>
                    </div>
                    
                    <?php if ($transaksi['metode_pembayaran'] == 'tunai'): ?>
                    <div style="padding: 15px; background-color: var(--light-color); border-radius: 6px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                            <span style="color: #6b7280;">Uang Bayar:</span>
                            <strong><?php echo formatRupiah($transaksi['uang_bayar']); ?></strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #6b7280;">Uang Kembali:</span>
                            <strong style="color: var(--secondary-color);">
                                <?php echo formatRupiah($transaksi['uang_kembali']); ?>
                            </strong>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Ringkasan Keuangan -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-dollar-sign"></i> Ringkasan Keuangan
            </div>
            <div class="card-body">
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <div style="display: flex; justify-content: space-between; padding: 12px; background-color: rgba(16, 185, 129, 0.05); border-radius: 6px;">
                        <span style="color: #6b7280;">Total Pendapatan:</span>
                        <strong style="color: var(--secondary-color); font-size: 18px;">
                            <?php echo formatRupiah($transaksi['total_harga']); ?>
                        </strong>
                    </div>
                    
                    <div style="display: flex; justify-content: space-between; padding: 12px; background-color: rgba(239, 68, 68, 0.05); border-radius: 6px;">
                        <span style="color: #6b7280;">Total Modal:</span>
                        <strong style="color: var(--danger-color); font-size: 18px;">
                            <?php echo formatRupiah($transaksi['total_modal']); ?>
                        </strong>
                    </div>
                    
                    <div style="display: flex; justify-content: space-between; padding: 12px; background-color: rgba(37, 99, 235, 0.05); border-radius: 6px;">
                        <span style="color: #6b7280;">Keuntungan Bersih:</span>
                        <strong style="color: var(--primary-color); font-size: 20px;">
                            <?php echo formatRupiah($transaksi['total_keuntungan']); ?>
                        </strong>
                    </div>
                    
                    <?php 
                    $persen_margin = $transaksi['total_harga'] > 0 ? 
                        ($transaksi['total_keuntungan'] / $transaksi['total_harga']) * 100 : 0;
                    ?>
                    <div style="text-align: center; padding-top: 10px; border-top: 2px solid var(--border-color);">
                        <div style="font-size: 12px; color: #6b7280; margin-bottom: 5px;">Persentase Margin</div>
                        <div style="font-size: 24px; font-weight: bold; color: var(--primary-color);">
                            <?php echo number_format($persen_margin, 1); ?>%
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Kolom Kanan - Detail Items -->
    <div>
        <div class="card">
            <div class="card-header">
                <i class="fas fa-shopping-cart"></i> Detail Pesanan (<?php echo count($detail_items); ?> items)
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Menu</th>
                                <th class="text-center">Qty</th>
                                <th class="text-right">Harga</th>
                                <th class="text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($detail_items as $item): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($item['nama_menu']); ?></strong>
                                    <br>
                                    <small style="color: #6b7280;">
                                        <?php echo $item['kode_menu']; ?> - 
                                        <span class="badge badge-primary" style="font-size: 10px;">
                                            <?php echo htmlspecialchars($item['nama_kategori']); ?>
                                        </span>
                                    </small>
                                </td>
                                <td class="text-center">
                                    <strong><?php echo $item['jumlah']; ?>x</strong>
                                </td>
                                <td class="text-right">
                                    <?php echo formatRupiah($item['harga_satuan']); ?>
                                </td>
                                <td class="text-right">
                                    <strong style="color: var(--primary-color);">
                                        <?php echo formatRupiah($item['subtotal']); ?>
                                    </strong>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr style="background-color: var(--light-color); font-weight: bold;">
                                <td colspan="3" class="text-right">TOTAL:</td>
                                <td class="text-right" style="color: var(--secondary-color); font-size: 18px;">
                                    <?php echo formatRupiah($transaksi['total_harga']); ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media (max-width: 768px) {
    div[style*="grid-template-columns: 1fr 1fr"] {
        grid-template-columns: 1fr !important;
    }
}
</style>