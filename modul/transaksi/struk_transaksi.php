<?php
/**
 * ============================================
 * STRUK TRANSAKSI (PRINT)
 * ============================================
 */

// Ambil ID dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    die('ID transaksi tidak valid!');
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
    die('Data transaksi tidak ditemukan!');
}

// Ambil detail items
$query_detail = "SELECT 
    dt.*,
    m.nama_menu
FROM detail_transaksi dt
JOIN menu_makanan m ON dt.menu_id = m.id
WHERE dt.transaksi_id = $id
ORDER BY m.nama_menu ASC";
$detail_items = fetchAll($query_detail);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk - <?php echo $transaksi['no_transaksi']; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            line-height: 1.4;
            padding: 20px;
            max-width: 350px;
            margin: 0 auto;
        }
        
        .struk-header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px dashed #000;
        }
        
        .struk-header h1 {
            font-size: 20px;
            margin-bottom: 5px;
        }
        
        .struk-header p {
            font-size: 11px;
            margin: 2px 0;
        }
        
        .struk-info {
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #000;
        }
        
        .struk-info .row {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
        }
        
        .struk-items {
            margin-bottom: 15px;
        }
        
        .item-row {
            margin-bottom: 8px;
        }
        
        .item-name {
            font-weight: bold;
            margin-bottom: 2px;
        }
        
        .item-detail {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
        }
        
        .struk-total {
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
            padding: 10px 0;
            margin: 15px 0;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
            font-size: 13px;
        }
        
        .total-row.grand {
            font-size: 16px;
            font-weight: bold;
            margin-top: 8px;
        }
        
        .struk-payment {
            margin-bottom: 15px;
        }
        
        .struk-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 2px dashed #000;
            font-size: 11px;
        }
        
        @media print {
            body {
                padding: 10px;
            }
            
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="struk-header">
        <h1>RUMAH MAKAN</h1>
        <p>Jl. Contoh No. 123, Yogyakarta</p>
        <p>Telp: 0274-123456</p>
    </div>
    
    <!-- Info Transaksi -->
    <div class="struk-info">
        <div class="row">
            <span>No. Transaksi</span>
            <strong><?php echo $transaksi['no_transaksi']; ?></strong>
        </div>
        <div class="row">
            <span>Tanggal</span>
            <span><?php echo date('d/m/Y H:i', strtotime($transaksi['tanggal_transaksi'])); ?></span>
        </div>
        <div class="row">
            <span>Kasir</span>
            <span><?php echo htmlspecialchars($transaksi['kasir']); ?></span>
        </div>
    </div>
    
    <!-- Items -->
    <div class="struk-items">
        <?php foreach ($detail_items as $item): ?>
        <div class="item-row">
            <div class="item-name"><?php echo htmlspecialchars($item['nama_menu']); ?></div>
            <div class="item-detail">
                <span><?php echo $item['jumlah']; ?> x <?php echo formatRupiah($item['harga_satuan']); ?></span>
                <strong><?php echo formatRupiah($item['subtotal']); ?></strong>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Total -->
    <div class="struk-total">
        <div class="total-row">
            <span>Subtotal</span>
            <strong><?php echo formatRupiah($transaksi['total_harga']); ?></strong>
        </div>
        <div class="total-row grand">
            <span>TOTAL</span>
            <strong><?php echo formatRupiah($transaksi['total_harga']); ?></strong>
        </div>
    </div>
    
    <!-- Payment -->
    <div class="struk-payment">
        <div class="row">
            <span>Metode Bayar</span>
            <strong style="text-transform: uppercase;"><?php echo $transaksi['metode_pembayaran']; ?></strong>
        </div>
        <?php if ($transaksi['metode_pembayaran'] == 'tunai'): ?>
        <div class="row">
            <span>Bayar</span>
            <span><?php echo formatRupiah($transaksi['uang_bayar']); ?></span>
        </div>
        <div class="row">
            <span>Kembali</span>
            <strong><?php echo formatRupiah($transaksi['uang_kembali']); ?></strong>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Footer -->
    <div class="struk-footer">
        <p>TERIMA KASIH</p>
        <p>ATAS KUNJUNGAN ANDA</p>
        <p style="margin-top: 10px;">~ Selamat Menikmati ~</p>
    </div>
    
    <!-- Print Button -->
    <div class="no-print" style="text-align: center; margin-top: 30px;">
        <button onclick="window.print()" style="padding: 10px 30px; background-color: #2563eb; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 14px;">
            <i class="fas fa-print"></i> Cetak Struk
        </button>
        <button onclick="window.close()" style="padding: 10px 30px; background-color: #6b7280; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; margin-left: 10px;">
            Tutup
        </button>
    </div>
    
    <script>
        // Auto print setelah load (opsional)
        // window.onload = function() {
        //     window.print();
        // }
    </script>
</body>
</html>