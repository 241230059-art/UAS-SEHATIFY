<?php
/* Topbar halaman pengguna. Memakai $user (data pengguna login) dari index.php. */
$namaTopbar = $user['nama'] ?? 'Pengguna';
$inisial = '';
foreach (array_slice(preg_split('/\s+/', trim($namaTopbar)), 0, 2) as $kata) {
    $inisial .= mb_strtoupper(mb_substr($kata, 0, 1));
}
?>
<header class="topbar">
    <div class="topbar-user">
        <span class="user-avatar" aria-hidden="true"><?= e($inisial) ?></span>
        <div class="user-info">
            <strong><?= e($namaTopbar) ?></strong>
            <span><?= e($user['email'] ?? 'Pengguna Sehatify') ?></span>
        </div>
    </div>
</header>
