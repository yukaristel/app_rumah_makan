<?php
/**
 * ============================================
 * LIST KATEGORI MENU
 * ============================================
 */

// Query kategori dengan jumlah menu
$query = "SELECT 
    k.*,
    COUNT(m.id) as jumlah_menu
FROM kategori_menu k
LEFT JOIN menu_makanan m ON k.id = m.kategori_id
GROUP BY k.id
ORDER BY k.nama_kategori ASC";
$kategori_list = fetchAll($query);
?>

<!-- Page Header -->
<div class="flex-between" style="margin-bottom: 20px;">
    <div>
        <h2 style="margin-bottom: 5px;">Kategori Menu</h2>
        <p style="color: #6b7280;">Kelola kategori menu makanan</p>
    </div>
    <a href="index.php?page=tambah_kategori" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Kategori
    </a>
</div>

<!-- Stats -->
<div class="stats-grid" style="margin-bottom: 20px;">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-tags"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo count($kategori_list); ?></h3>
            <p>Total Kategori</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-utensils"></i>
        </div>
        <div class="stat-info">
            <?php 
            $total_menu = 0;
            foreach ($kategori_list as $k) {
                $total_menu += $k['jumlah_menu'];
            }
            ?>
            <h3><?php echo $total_menu; ?></h3>
            <p>Total Menu</p>
        </div>
    </div>
</div>

<!-- Grid Layout -->
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
    <?php foreach ($kategori_list as $kategori): ?>
    <div class="card">
        <div class="card-body">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
                <div style="flex: 1;">
                    <h3 style="margin-bottom: 8px; color: var(--primary-color);">
                        <?php echo htmlspecialchars($kategori['nama_kategori']); ?>
                    </h3>
                    <p style="color: #6b7280; font-size: 13px; line-height: 1.6; margin-bottom: 10px;">
                        <?php echo $kategori['deskripsi'] ? htmlspecialchars($kategori['deskripsi']) : '<em>Tidak ada deskripsi</em>'; ?>
                    </p>
                </div>
            </div>
            
            <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 15px; border-top: 1px solid var(--border-color);">
                <div>
                    <span class="badge badge-primary" style="font-size: 13px;">
                        <i class="fas fa-utensils"></i> <?php echo $kategori['jumlah_menu']; ?> Menu
                    </span>
                </div>
                <div style="display: flex; gap: 5px;">
                    <a href="index.php?page=edit_kategori&id=<?php echo $kategori['id']; ?>" 
                       class="btn btn-sm btn-warning" 
                       title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a href="config/kategori_proses.php?action=delete&id=<?php echo $kategori['id']; ?>" 
                       class="btn btn-sm btn-danger" 
                       title="Hapus"
                       onclick="return confirmDelete('Apakah Anda yakin ingin menghapus kategori <?php echo htmlspecialchars($kategori['nama_kategori']); ?>?')">
                        <i class="fas fa-trash"></i>
                    </a>
                </div>
            </div>
            
            <div style="margin-top: 10px; font-size: 11px; color: #9ca3af;">
                <i class="fas fa-clock"></i> Dibuat: <?php echo formatTanggal($kategori['created_at']); ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php if (count($kategori_list) == 0): ?>
<div class="card">
    <div class="card-body">
        <div class="text-center" style="padding: 60px 20px; color: #6b7280;">
            <i class="fas fa-tags" style="font-size: 64px; margin-bottom: 20px; opacity: 0.3;"></i>
            <h3>Belum Ada Kategori Menu</h3>
            <p style="margin: 15px 0;">Mulai tambahkan kategori menu pertama Anda</p>
            <a href="index.php?page=tambah_kategori" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Kategori
            </a>
        </div>
    </div>
</div>
<?php endif; ?>

<style>
@media (max-width: 768px) {
    div[style*="grid-template-columns: repeat(auto-fill, minmax(300px, 1fr))"] {
        grid-template-columns: 1fr !important;
    }
}
</style>