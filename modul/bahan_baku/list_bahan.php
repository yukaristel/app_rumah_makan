<?php
/**
 * ============================================
 * LIST BAHAN BAKU
 * ============================================
 * Menampilkan daftar semua bahan baku
 */

// Filter
$filter_satuan = isset($_GET['satuan']) ? $_GET['satuan'] : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Query dengan filter
$query = "SELECT * FROM bahan_baku WHERE 1=1";

if (!empty($filter_satuan)) {
    $query .= " AND satuan = '" . escape($filter_satuan) . "'";
}

if (!empty($search)) {
    $search_escaped = escape($search);
    $query .= " AND (kode_bahan LIKE '%$search_escaped%' OR nama_bahan LIKE '%$search_escaped%')";
}

$query .= " ORDER BY nama_bahan ASC";
$bahan_list = fetchAll($query);

// Hitung total nilai stok
$total_nilai_stok = 0;
foreach ($bahan_list as $bahan) {
    $total_nilai_stok += $bahan['stok_tersedia'] * $bahan['harga_beli_per_satuan'];
}
?>

<!-- Page Header -->
<div class="flex-between" style="margin-bottom: 20px;">
    <div>
        <h2 style="margin-bottom: 5px;">Daftar Bahan Baku</h2>
        <p style="color: #6b7280;">Kelola data bahan baku rumah makan</p>
    </div>
    <a href="index.php?page=tambah_bahan" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Bahan Baru
    </a>
</div>

<!-- Filter & Search -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-body">
        <form method="GET" action="index.php" style="display: flex; gap: 15px; align-items: end;">
            <input type="hidden" name="page" value="list_bahan">
            
            <div class="form-group" style="flex: 1; margin: 0;">
                <label class="form-label">Cari Bahan</label>
                <input type="text" name="search" class="form-control" placeholder="Cari kode atau nama bahan..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            
            <div class="form-group" style="width: 200px; margin: 0;">
                <label class="form-label">Filter Satuan</label>
                <select name="satuan" class="form-control">
                    <option value="">Semua Satuan</option>
                    <option value="kg" <?php echo $filter_satuan == 'kg' ? 'selected' : ''; ?>>Kilogram (kg)</option>
                    <option value="gram" <?php echo $filter_satuan == 'gram' ? 'selected' : ''; ?>>Gram</option>
                    <option value="liter" <?php echo $filter_satuan == 'liter' ? 'selected' : ''; ?>>Liter</option>
                    <option value="ml" <?php echo $filter_satuan == 'ml' ? 'selected' : ''; ?>>Mililiter (ml)</option>
                    <option value="pcs" <?php echo $filter_satuan == 'pcs' ? 'selected' : ''; ?>>Pieces (pcs)</option>
                    <option value="sachet" <?php echo $filter_satuan == 'sachet' ? 'selected' : ''; ?>>Sachet</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i> Cari
            </button>
            
            <a href="index.php?page=list_bahan" class="btn btn-secondary">
                <i class="fas fa-redo"></i> Reset
            </a>
        </form>
    </div>
</div>

<!-- Stats Card -->
<div class="stats-grid" style="margin-bottom: 20px;">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-box"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo count($bahan_list); ?></h3>
            <p>Total Bahan Baku</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-dollar-sign"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo formatRupiah($total_nilai_stok); ?></h3>
            <p>Total Nilai Stok</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="stat-info">
            <?php 
            $stok_menipis = 0;
            foreach ($bahan_list as $b) {
                if ($b['stok_tersedia'] < $b['stok_minimum']) $stok_menipis++;
            }
            ?>
            <h3><?php echo $stok_menipis; ?></h3>
            <p>Stok Menipis</p>
        </div>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-list"></i> Daftar Bahan (<?php echo count($bahan_list); ?> items)
    </div>
    <div class="card-body">
        <?php if (count($bahan_list) > 0): ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="10%">Kode</th>
                        <th width="20%">Nama Bahan</th>
                        <th width="10%">Satuan</th>
                        <th width="12%" class="text-center">Stok Tersedia</th>
                        <th width="12%" class="text-center">Stok Minimum</th>
                        <th width="13%" class="text-right">Harga Beli</th>
                        <th width="8%" class="text-center">Status</th>
                        <th width="10%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($bahan_list as $bahan): 
                        $status = $bahan['stok_tersedia'] < $bahan['stok_minimum'] ? 'rendah' : 'aman';
                        $nilai_stok = $bahan['stok_tersedia'] * $bahan['harga_beli_per_satuan'];
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><strong><?php echo htmlspecialchars($bahan['kode_bahan']); ?></strong></td>
                        <td>
                            <strong><?php echo htmlspecialchars($bahan['nama_bahan']); ?></strong>
                            <br>
                            <small style="color: #6b7280;">
                                Nilai: <?php echo formatRupiah($nilai_stok); ?>
                            </small>
                        </td>
                        <td>
                            <span class="badge badge-secondary"><?php echo strtoupper($bahan['satuan']); ?></span>
                        </td>
                        <td class="text-center">
                            <strong style="color: <?php echo $status == 'rendah' ? 'var(--danger-color)' : 'var(--secondary-color)'; ?>">
                                <?php echo number_format($bahan['stok_tersedia'], 2); ?>
                            </strong>
                        </td>
                        <td class="text-center">
                            <?php echo number_format($bahan['stok_minimum'], 2); ?>
                        </td>
                        <td class="text-right">
                            <?php echo formatRupiah($bahan['harga_beli_per_satuan']); ?>
                            <br>
                            <small style="color: #6b7280;">/ <?php echo $bahan['satuan']; ?></small>
                        </td>
                        <td class="text-center">
                            <?php if ($status == 'rendah'): ?>
                                <span class="badge badge-danger">
                                    <i class="fas fa-exclamation-triangle"></i> Rendah
                                </span>
                            <?php else: ?>
                                <span class="badge badge-success">
                                    <i class="fas fa-check-circle"></i> Aman
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <a href="index.php?page=edit_bahan&id=<?php echo $bahan['id']; ?>" class="btn btn-sm btn-warning" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="config/bahan_proses.php?action=delete&id=<?php echo $bahan['id']; ?>" 
                               class="btn btn-sm btn-danger" 
                               title="Hapus"
                               onclick="return confirmDelete('Apakah Anda yakin ingin menghapus bahan <?php echo htmlspecialchars($bahan['nama_bahan']); ?>?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="text-center" style="padding: 60px 20px; color: #6b7280;">
            <i class="fas fa-box-open" style="font-size: 64px; margin-bottom: 20px; opacity: 0.3;"></i>
            <h3>Belum Ada Data Bahan Baku</h3>
            <p style="margin: 15px 0;">Mulai tambahkan bahan baku pertama Anda</p>
            <a href="index.php?page=tambah_bahan" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Bahan Baru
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