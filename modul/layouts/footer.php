<?php
/**
 * ============================================
 * FOOTER LAYOUT
 * ============================================
 * Menampilkan footer aplikasi
 */

$current_year = date('Y');
?>

<footer class="no-print" style="background-color: var(--white-color); padding: 20px; text-align: center; border-top: 1px solid var(--border-color); margin-top: 30px;">
    <div style="color: #6b7280; font-size: 14px;">
        <p style="margin-bottom: 10px;">
            <strong style="color: var(--primary-color);">Aplikasi Rumah Makan</strong> &copy; <?php echo $current_year; ?>
        </p>
        <p style="font-size: 12px; margin: 0;">
            Dibuat untuk PKL - Manajemen Rumah Makan
        </p>
    </div>
</footer>

<style>
/* Tambahan style untuk footer */
@media print {
    footer {
        display: none;
    }
}

@media (max-width: 768px) {
    footer {
        font-size: 12px;
        padding: 15px;
    }
}
</style>