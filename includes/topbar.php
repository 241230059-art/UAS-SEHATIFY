<?php
$namaPengguna = $_SESSION['nama_lengkap'] ?? 'Mahasiswa';
?>

<header class="topbar">
    <div class="topbar-user">

        <div class="user-avatar">
            <?= htmlspecialchars(strtoupper(substr($namaPengguna, 0, 1))) ?>
        </div>

        <div class="user-info">
            <strong><?= htmlspecialchars($namaPengguna) ?></strong>
            <span>Pengguna Sehatify</span>
        </div>

    </div>
</header>