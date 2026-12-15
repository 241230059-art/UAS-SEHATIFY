
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar">
    <div class="sidebar-brand">
        <img src="../assets/img/Logo sehatify.png" alt="Logo Sehatify">
        <div class="brand-text">
            <h2>Sehatify</h2>
            <span>Portal Kesehatan Kampus</span>
        </div>
    </div>

    <nav class="sidebar-menu">
        <a href="dashboard.php"
           class="menu-item <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
            <span class="menu-icon">▦</span>
            <span>Dashboard</span>
        </a>

        <a href="riwayat.php"
           class="menu-item <?= $currentPage === 'riwayat.php' ? 'active' : '' ?>">
            <span class="menu-icon">◷</span>
            <span>Riwayat Penilaian</span>
        </a>

        <a href="profil.php"
           class="menu-item <?= $currentPage === 'profil.php' ? 'active' : '' ?>">
            <span class="menu-icon">♙</span>
            <span>Profil</span>
        </a>
    </nav>

    <div class="sidebar-bottom">
        <a href="../proses/logout.php" class="menu-item logout-item">
            <span class="menu-icon">⇥</span>
            <span>Keluar</span>
        </a>
    </div>
</aside>
