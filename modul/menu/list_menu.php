<?php
/**
 * ============================================
 * LIST MENU MAKANAN
 * ============================================
 */

// Filter
$filter_kategori = isset($_GET['kategori_id']) ? (int)$_GET['kategori_id'] : 0;
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Query menu dengan filter
$query = "SELECT 
    m.*,
    k.nama_kategori
FROM menu_makanan m
JOIN kategori_menu k ON m.kategori_id = k.id
WHERE 1=1";

if ($filter_kategori > 0) {
    $query .= " AND m.kategori_id = $filter_kategori";
}

if (!empty($filter_status)) {
    $query .= " AND m.status = '" . escape($filter_status) . "'";
}

if (!empty($search)) {
    $search_escaped = escape($search);
    $query .= " AND (m.kode_menu LIKE '%$search_escaped%' OR m.nama_menu LIKE '%$search_escaped%')";
}

$query .= " ORDER BY m.nama_menu ASC";
$menu_list = fetchAll($query);

// Ambil daftar kategori untuk filter
$kategori_list = fetchAll("SELECT id, nama_kategori FROM kategori_menu ORDER BY nama_kategori ASC");
?>

<!-- Page Header -->
<div class="flex-between" style="margin-bottom: 20px;">
    <div>
        <h2 style="margin-bottom: 5px;">Menu Makanan</h2>
        <p style="color: #6b7280;">Kelola menu makanan & resep</p>
    </div>
    <a href="index.php?page=tambah_menu" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Menu Baru
    </a>
</div>

<!-- Filter & Search -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-body">
        <form method="GET" action="index.php" style="display: flex; gap: 15px; align-items: end; flex-wrap: wrap;">
            <input type="hidden" name="page" value="list_menu">
            
            <div class="form-group" style="flex: 1; margin: 0; min-width: 200px;">
                <label class="form-label">Cari Menu</label>
                <input type="text" name="search" class="form-control" placeholder="Cari kode atau nama menu..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            
            <div class="form-group" style="width: 200px; margin: 0;">
                <label class="form-label">Kategori</label>
                <select name="kategori_id" class="form-control">
                    <option value="0">Semua Kategori</option>
                    <?php foreach ($kategori_list as $kat): ?>
                    <option value="<?php echo $kat['id']; ?>" <?php echo $filter_kategori == $kat['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($kat['nama_kategori']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group" style="width: 150px; margin: 0;">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="">Semua Status</option>
                    <option value="tersedia" <?php echo $filter_status == 'tersedia' ? 'selected' : ''; ?>>Tersedia</option>
                    <option value="habis" <?php echo $filter_status == 'habis' ? 'selected' : ''; ?>>Habis</option>
                    <option value="tidak_tersedia" <?php echo $filter_status == 'tidak_tersedia' ? 'selected' : ''; ?>>Tidak Tersedia</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i> Cari
            </button>
            
            <a href="index.php?page=list_menu" class="btn btn-secondary">
                <i class="fas fa-redo"></i> Reset
            </a>
        </form>
    </div>
</div>

<!-- Stats -->
<div class="stats-grid" style="margin-bottom: 20px;">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-utensils"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo count($menu_list); ?></h3>
            <p>Total Menu</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-info">
            <?php 
            $tersedia = 0;
            foreach ($menu_list as $m) {
                if ($m['status'] == 'tersedia') $tersedia++;
            }
            ?>
            <h3><?php echo $tersedia; ?></h3>
            <p>Menu Tersedia</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-chart-line"></i>
        </div>
        <div class="stat-info">
            <?php 
            $total_margin = 0;
            foreach ($menu_list as $m) {
                $total_margin += $m['margin_keuntungan'];
            }
            $avg_margin = count($menu_list) > 0 ? $total_margin / count($menu_list) : 0;
            ?>
            <h3><?php echo formatRupiah($avg_margin); ?></h3>
            <p>Rata-rata Margin</p>
        </div>
    </div>
</div>

<!-- Grid Menu -->
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px;">
    <?php foreach ($menu_list as $menu): 
        // Tentukan badge status
        $status_badge = '';
        $status_color = '';
        switch($menu['status']) {
            case 'tersedia':
                $status_badge = 'success';
                $status_color = 'var(--secondary-color)';
                break;
            case 'habis':
                $status_badge = 'warning';
                $status_color = 'var(--warning-color)';
                break;
            case 'tidak_tersedia':
                $status_badge = 'danger';
                $status_color = 'var(--danger-color)';
                break;
        }
        
        // Hitung persentase margin
        $persen_margin = $menu['harga_jual'] > 0 ? ($menu['margin_keuntungan'] / $menu['harga_jual']) * 100 : 0;
    ?>
    <div class="card" style="overflow: hidden;">
        <!-- Foto Menu -->
        <div style="height: 180px; background-color: var(--light-color); position: relative; overflow: hidden;">
            <?php if ($menu['foto_menu'] && file_exists("uploads/menu/" . $menu['foto_menu'])): ?>
                <img src="uploads/menu/<?php echo $menu['foto_menu']; ?>" 
                     alt="<?php echo htmlspecialchars($menu['nama_menu']); ?>"
                     style="width: 100%; height: 100%; object-fit: cover;">
            <?php else: ?>
                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #9ca3af;">
                    <i class="fas fa-image" style="font-size: 48px;"></i>
                </div>
            <?php endif; ?>
            
            <!-- Status Badge -->
            <div style="position: absolute; top: 10px; right: 10px;">
                <span class="badge badge-<?php echo $status_badge; ?>" style="font-size: 11px; text-transform: capitalize;">
                    <?php echo str_replace('_', ' ', $menu['status']); ?>
                </span>
            </div>
        </div>
        
        <div class="card-body">
            <!-- Kategori & Kode -->
            <div style="margin-bottom: 8px;">
                <span class="badge badge-primary" style="font-size: 11px;">
                    <?php echo htmlspecialchars($menu['nama_kategori']); ?>
                </span>
                <span style="color: #6b7280; font-size: 11px; margin-left: 5px;">
                    <?php echo $menu['kode_menu']; ?>
                </span>
            </div>
            
            <!-- Nama Menu -->
            <h3 style="margin-bottom: 12px; font-size: 16px; color: var(--dark-color);">
                <?php echo htmlspecialchars($menu['nama_menu']); ?>
            </h3>
            
            <!-- Harga -->
            <div style="margin-bottom: 12px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                    <span style="font-size: 12px; color: #6b7280;">Modal:</span>
                    <span style="font-weight: 600; color: var(--danger-color);">
                        <?php echo formatRupiah($menu['harga_modal']); ?>
                    </span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                    <span style="font-size: 12px; color: #6b7280;">Jual:</span>
                    <span style="font-weight: 600; color: var(--secondary-color);">
                        <?php echo formatRupiah($menu['harga_jual']); ?>
                    </span>
                </div>
                <div style="display: flex; justify-content: space-between; padding-top: 8px; border-top: 1px solid var(--border-color);">
                    <span style="font-size: 12px; color: #6b7280;">Margin:</span>
                    <span style="font-weight: bold; color: var(--primary-color);">
                        <?php echo formatRupiah($menu['margin_keuntungan']); ?> (<?php echo number_format($persen_margin, 1); ?>%)
                    </span>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 5px; margin-top: 15px;">
                <a href="index.php?page=detail_menu&id=<?php echo $menu['id']; ?>" 
                   class="btn btn-sm btn-primary" 
                   title="Detail & Resep"
                   style="padding: 8px 5px; font-size: 11px;">
                    <i class="fas fa-eye"></i>
                </a>
                <a href="index.php?page=resep_menu&id=<?php echo $menu['id']; ?>" 
                   class="btn btn-sm btn-secondary" 
                   title="Kelola Resep"
                   style="padding: 8px 5px; font-size: 11px;">
                    <i class="fas fa-list"></i>
                </a>
                <a href="index.php?page=edit_menu&id=<?php echo $menu['id']; ?>" 
                   class="btn btn-sm btn-warning" 
                   title="Edit"
                   style="padding: 8px 5px; font-size: 11px;">
                    <i class="fas fa-edit"></i>
                </a>
                <a href="config/menu_proses.php?action=delete&id=<?php echo $menu['id']; ?>" 
                   class="btn btn-sm btn-danger" 
                   title="Hapus"
                   style="padding: 8px 5px; font-size: 11px;"
                   onclick="return confirmDelete('Apakah Anda yakin ingin menghapus menu <?php echo htmlspecialchars($menu['nama_menu']); ?>?')">
                    <i class="fas fa-trash"></i>
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php if (count($menu_list) == 0): ?>
<div class="card">
    <div class="card-body">
        <div class="text-center" style="padding: 60px 20px; color: #6b7280;">
            <i class="fas fa-utensils" style="font-size: 64px; margin-bottom: 20px; opacity: 0.3;"></i>
            <h3>Belum Ada Menu</h3>
            <p style="margin: 15px 0;">
                <?php if (!empty($search) || $filter_kategori > 0 || !empty($filter_status)): ?>
                    Tidak ada menu dengan filter yang dipilih
                <?php else: ?>
                    Mulai tambahkan menu makanan pertama Anda
                <?php endif; ?>
            </p>
            <a href="index.php?page=tambah_menu" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Menu Baru
            </a>
        </div>
    </div>
</div>
<?php endif; ?>

<style>
@media (max-width: 768px) {
    div[style*="grid-template-columns: repeat(auto-fill, minmax(280px, 1fr))"] {
        grid-template-columns: 1fr !important;
    }
}
</style>