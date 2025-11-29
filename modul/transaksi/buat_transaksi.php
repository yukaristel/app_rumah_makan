<?php
/**
 * ============================================
 * FORM BUAT TRANSAKSI PENJUALAN
 * ============================================
 */

// Ambil daftar menu yang tersedia
$query_menu = "SELECT m.*, k.nama_kategori 
               FROM menu_makanan m 
               JOIN kategori_menu k ON m.kategori_id = k.id 
               WHERE m.status = 'tersedia'
               ORDER BY k.nama_kategori ASC, m.nama_menu ASC";
$menu_list = fetchAll($query_menu);

// Generate nomor transaksi
$no_transaksi = generateNoTransaksi();
?>

<!-- Page Header -->
<div class="flex-between" style="margin-bottom: 20px;">
    <div>
        <h2 style="margin-bottom: 5px;">Transaksi Penjualan Baru</h2>
        <p style="color: #6b7280;">Buat transaksi penjualan menu</p>
    </div>
    <a href="index.php?page=list_transaksi" class="btn btn-secondary">
        <i class="fas fa-history"></i> Riwayat Transaksi
    </a>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px;">
    <!-- Kolom Kiri - Daftar Menu -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-utensils"></i> Pilih Menu
        </div>
        <div class="card-body">
            <?php if (count($menu_list) > 0): ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px;">
                <?php 
                $current_kategori = '';
                foreach ($menu_list as $menu): 
                    // Tampilkan header kategori
                    if ($current_kategori != $menu['nama_kategori']) {
                        if ($current_kategori != '') {
                            echo '</div></div>'; // Tutup kategori sebelumnya
                        }
                        $current_kategori = $menu['nama_kategori'];
                        echo '<div style="grid-column: 1/-1; margin-top: 15px;">';
                        echo '<h4 style="margin-bottom: 10px; color: var(--primary-color); border-bottom: 2px solid var(--primary-color); padding-bottom: 5px;">';
                        echo htmlspecialchars($current_kategori);
                        echo '</h4>';
                        echo '<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px;">';
                    }
                ?>
                <div class="menu-item-card" 
                     onclick="tambahKeKeranjang(<?php echo $menu['id']; ?>, '<?php echo htmlspecialchars($menu['nama_menu'], ENT_QUOTES); ?>', <?php echo $menu['harga_jual']; ?>, <?php echo $menu['harga_modal']; ?>)"
                     style="border: 2px solid var(--border-color); border-radius: 8px; padding: 15px; cursor: pointer; transition: all 0.3s; text-align: center; background-color: var(--white-color);">
                    <?php if ($menu['foto_menu'] && file_exists("uploads/menu/" . $menu['foto_menu'])): ?>
                        <img src="uploads/menu/<?php echo $menu['foto_menu']; ?>" 
                             style="width: 100%; height: 100px; object-fit: cover; border-radius: 6px; margin-bottom: 10px;">
                    <?php else: ?>
                        <div style="width: 100%; height: 100px; background-color: var(--light-color); border-radius: 6px; margin-bottom: 10px; display: flex; align-items: center; justify-content: center; color: #9ca3af;">
                            <i class="fas fa-image" style="font-size: 32px;"></i>
                        </div>
                    <?php endif; ?>
                    <div style="font-weight: 600; font-size: 14px; margin-bottom: 5px; color: var(--dark-color);">
                        <?php echo htmlspecialchars($menu['nama_menu']); ?>
                    </div>
                    <div style="color: var(--primary-color); font-weight: bold;">
                        <?php echo formatRupiah($menu['harga_jual']); ?>
                    </div>
                </div>
                <?php 
                endforeach; 
                if ($current_kategori != '') {
                    echo '</div></div>'; // Tutup kategori terakhir
                }
                ?>
            </div>
            <?php else: ?>
            <div class="text-center" style="padding: 40px 20px; color: #6b7280;">
                <i class="fas fa-exclamation-triangle" style="font-size: 48px; margin-bottom: 15px; opacity: 0.3;"></i>
                <p>Tidak ada menu yang tersedia</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Kolom Kanan - Keranjang -->
    <div>
        <div class="card" style="position: sticky; top: 80px;">
            <div class="card-header" style="background-color: var(--primary-color); color: white;">
                <i class="fas fa-shopping-cart"></i> Keranjang (<span id="total-items">0</span>)
            </div>
            <div class="card-body">
                <form action="config/transaksi_proses.php?action=create" method="POST" id="formTransaksi">
                    <input type="hidden" name="no_transaksi" value="<?php echo $no_transaksi; ?>">
                    <input type="hidden" name="total_harga" id="total_harga" value="0">
                    <input type="hidden" name="total_modal" id="total_modal" value="0">
                    
                    <!-- Info Transaksi -->
                    <div style="margin-bottom: 15px; padding: 10px; background-color: var(--light-color); border-radius: 6px;">
                        <div style="font-size: 11px; color: #6b7280; margin-bottom: 3px;">No. Transaksi</div>
                        <div style="font-weight: bold;"><?php echo $no_transaksi; ?></div>
                    </div>
                    
                    <!-- Daftar Item -->
                    <div id="cart-items" style="max-height: 300px; overflow-y: auto; margin-bottom: 15px;">
                        <div class="text-center" style="padding: 40px 20px; color: #9ca3af;">
                            <i class="fas fa-shopping-cart" style="font-size: 48px; margin-bottom: 10px;"></i>
                            <p style="font-size: 13px;">Keranjang masih kosong</p>
                        </div>
                    </div>
                    
                    <!-- Total -->
                    <div style="padding: 15px; background-color: var(--light-color); border-radius: 8px; margin-bottom: 15px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                            <span style="color: #6b7280;">Subtotal:</span>
                            <strong id="subtotal-display">Rp 0</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding-top: 8px; border-top: 2px solid var(--primary-color);">
                            <strong>TOTAL:</strong>
                            <strong id="total-display" style="font-size: 18px; color: var(--primary-color);">Rp 0</strong>
                        </div>
                    </div>
                    
                    <!-- Metode Pembayaran -->
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label class="form-label required">Metode Pembayaran</label>
                        <select name="metode_pembayaran" id="metode_pembayaran" class="form-control" required onchange="toggleUangBayar()">
                            <option value="tunai">Tunai</option>
                            <option value="debit">Debit</option>
                            <option value="qris">QRIS</option>
                            <option value="transfer">Transfer</option>
                        </select>
                    </div>
                    
                    <!-- Uang Bayar (hanya untuk tunai) -->
                    <div id="uang-bayar-group" class="form-group" style="margin-bottom: 15px;">
                        <label class="form-label">Uang Bayar</label>
                        <input 
                            type="number" 
                            name="uang_bayar" 
                            id="uang_bayar"
                            class="form-control" 
                            placeholder="0"
                            step="100"
                            min="0"
                            oninput="hitungKembalian()"
                        >
                        <div id="kembalian-display" style="margin-top: 8px; padding: 10px; background-color: rgba(16, 185, 129, 0.1); border-radius: 6px; display: none;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span style="color: #6b7280;">Kembalian:</span>
                                <strong id="kembalian-value" style="color: var(--secondary-color); font-size: 16px;">Rp 0</strong>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Buttons -->
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <button type="submit" class="btn btn-primary" style="width: 100%;" id="btn-submit">
                            <i class="fas fa-check"></i> Proses Transaksi
                        </button>
                        <button type="button" class="btn btn-danger" style="width: 100%;" onclick="resetKeranjang()">
                            <i class="fas fa-trash"></i> Reset Keranjang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let cart = [];

// Tambah menu ke keranjang
function tambahKeKeranjang(id, nama, harga, modal) {
    // Cek apakah sudah ada
    const index = cart.findIndex(item => item.id === id);
    
    if (index !== -1) {
        // Sudah ada, tambah jumlah
        cart[index].jumlah++;
    } else {
        // Belum ada, tambah baru
        cart.push({
            id: id,
            nama: nama,
            harga: harga,
            modal: modal,
            jumlah: 1
        });
    }
    
    updateKeranjang();
}

// Update tampilan keranjang
function updateKeranjang() {
    const cartItems = document.getElementById('cart-items');
    const totalItems = document.getElementById('total-items');
    
    if (cart.length === 0) {
        cartItems.innerHTML = `
            <div class="text-center" style="padding: 40px 20px; color: #9ca3af;">
                <i class="fas fa-shopping-cart" style="font-size: 48px; margin-bottom: 10px;"></i>
                <p style="font-size: 13px;">Keranjang masih kosong</p>
            </div>
        `;
        totalItems.textContent = '0';
        document.getElementById('total-display').textContent = 'Rp 0';
        document.getElementById('subtotal-display').textContent = 'Rp 0';
        document.getElementById('btn-submit').disabled = true;
        return;
    }
    
    let html = '';
    let total = 0;
    let totalModal = 0;
    let totalQty = 0;
    
    cart.forEach((item, index) => {
        const subtotal = item.harga * item.jumlah;
        const subtotalModal = item.modal * item.jumlah;
        total += subtotal;
        totalModal += subtotalModal;
        totalQty += item.jumlah;
        
        html += `
            <div style="padding: 12px; border: 1px solid var(--border-color); border-radius: 6px; margin-bottom: 10px;">
                <div style="font-weight: 600; font-size: 13px; margin-bottom: 8px;">${item.nama}</div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                    <div style="font-size: 12px; color: #6b7280;">${formatRupiah(item.harga)}</div>
                    <div style="display: flex; gap: 5px; align-items: center;">
                        <button type="button" onclick="kurangiJumlah(${index})" class="btn btn-sm btn-secondary" style="padding: 2px 8px;">
                            <i class="fas fa-minus"></i>
                        </button>
                        <input type="text" value="${item.jumlah}" readonly style="width: 40px; text-align: center; border: 1px solid var(--border-color); border-radius: 4px; padding: 2px;">
                        <button type="button" onclick="tambahJumlah(${index})" class="btn btn-sm btn-secondary" style="padding: 2px 8px;">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 8px; border-top: 1px solid var(--border-color);">
                    <strong style="font-size: 13px;">Subtotal:</strong>
                    <strong style="color: var(--primary-color);">${formatRupiah(subtotal)}</strong>
                </div>
                <input type="hidden" name="menu_id[]" value="${item.id}">
                <input type="hidden" name="jumlah[]" value="${item.jumlah}">
                <input type="hidden" name="harga_satuan[]" value="${item.harga}">
                <input type="hidden" name="harga_modal[]" value="${item.modal}">
            </div>
        `;
    });
    
    cartItems.innerHTML = html;
    totalItems.textContent = totalQty;
    document.getElementById('total-display').textContent = formatRupiah(total);
    document.getElementById('subtotal-display').textContent = formatRupiah(total);
    document.getElementById('total_harga').value = total;
    document.getElementById('total_modal').value = totalModal;
    document.getElementById('btn-submit').disabled = false;
    
    hitungKembalian();
}

// Tambah jumlah
function tambahJumlah(index) {
    cart[index].jumlah++;
    updateKeranjang();
}

// Kurangi jumlah
function kurangiJumlah(index) {
    if (cart[index].jumlah > 1) {
        cart[index].jumlah--;
    } else {
        cart.splice(index, 1);
    }
    updateKeranjang();
}

// Reset keranjang
function resetKeranjang() {
    if (confirm('Apakah Anda yakin ingin mengosongkan keranjang?')) {
        cart = [];
        updateKeranjang();
    }
}

// Toggle uang bayar
function toggleUangBayar() {
    const metode = document.getElementById('metode_pembayaran').value;
    const group = document.getElementById('uang-bayar-group');
    const input = document.getElementById('uang_bayar');
    
    if (metode === 'tunai') {
        group.style.display = 'block';
        input.required = true;
    } else {
        group.style.display = 'none';
        input.required = false;
        input.value = '';
        document.getElementById('kembalian-display').style.display = 'none';
    }
}

// Hitung kembalian
function hitungKembalian() {
    const total = parseFloat(document.getElementById('total_harga').value) || 0;
    const bayar = parseFloat(document.getElementById('uang_bayar').value) || 0;
    const kembalian = bayar - total;
    
    if (bayar > 0 && kembalian >= 0) {
        document.getElementById('kembalian-display').style.display = 'block';
        document.getElementById('kembalian-value').textContent = formatRupiah(kembalian);
    } else {
        document.getElementById('kembalian-display').style.display = 'none';
    }
}

// Format rupiah
function formatRupiah(angka) {
    return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// Form validation
document.getElementById('formTransaksi').addEventListener('submit', function(e) {
    if (cart.length === 0) {
        e.preventDefault();
        alert('Keranjang masih kosong!');
        return false;
    }
    
    const metode = document.getElementById('metode_pembayaran').value;
    if (metode === 'tunai') {
        const total = parseFloat(document.getElementById('total_harga').value);
        const bayar = parseFloat(document.getElementById('uang_bayar').value) || 0;
        
        if (bayar < total) {
            e.preventDefault();
            alert('Uang bayar tidak cukup!');
            return false;
        }
    }
    
    return true;
});

// Hover effect untuk menu card
document.querySelectorAll('.menu-item-card').forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-5px)';
        this.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
        this.style.borderColor = 'var(--primary-color)';
    });
    card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
        this.style.boxShadow = 'none';
        this.style.borderColor = 'var(--border-color)';
    });
});

// Init
toggleUangBayar();
</script>

<style>
@media (max-width: 768px) {
    div[style*="grid-template-columns: 2fr 1fr"] {
        grid-template-columns: 1fr !important;
    }
}
</style>