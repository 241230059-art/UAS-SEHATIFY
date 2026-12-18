<?php
/* Sidebar halaman pengguna (login). Memakai $page dari router index.php. */
/** @var string $page */
$page = $page ?? ($_GET['page'] ?? 'dashboard');
$menuSidebar = [
    'dashboard' => ['▦', 'Dashboard'],
    'riwayat'   => ['◷', 'Riwayat Penilaian'],
    'profil'    => ['♙', 'Profil'],
];
// Halaman hasil dibuka dari riwayat/penilaian, jadi menu Riwayat ikut menyala.
$menuAktif = ($page === 'hasil') ? 'riwayat' : $page;
?>
<aside class="sidebar">
    <a class="merek" href="index.php?page=dashboard">
        <img src="assets/img/logo.png" alt="Logo Sehatify">
        <span class="merek-teks"><strong>Sehatify</strong><small>Portal Kesehatan Kampus</small></span>
    </a>

    <nav class="menu-daftar" aria-label="Menu utama">
        <?php foreach ($menuSidebar as $kunci => [$ikon, $nama]): ?>
            <a class="menu <?= $menuAktif === $kunci ? 'aktif' : '' ?>" href="index.php?page=<?= $kunci ?>"
               <?= $menuAktif === $kunci ? 'aria-current="page"' : '' ?>>
                <span class="menu-ikon" aria-hidden="true"><?= $ikon ?></span><span><?= $nama ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <form class="keluar" method="post" action="proses/logout.php">
        <input type="hidden" name="token" value="<?= token() ?>">
        <button type="submit" class="menu"><span class="menu-ikon" aria-hidden="true">⇥</span><span>Keluar</span></button>
    </form>
</aside>
