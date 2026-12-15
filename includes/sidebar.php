<aside class="sidebar">
  <a class="merek" href="index.php?page=dashboard"><img src="assets/img/logo.png" alt=""><span>Sehatify<br><small>Portal Kesehatan Kampus</small></span></a>
  <?php foreach (['dashboard'=>'Dashboard','riwayat'=>'Riwayat Penilaian','profil'=>'Profil'] as $k=>$v): ?>
    <a class="menu <?= $page===$k?'aktif':'' ?>" href="index.php?page=<?= $k ?>"><?= $v ?></a>
  <?php endforeach ?>
  <form class="keluar" method="post" action="proses/logout.php">
    <input type="hidden" name="token" value="<?= token() ?>"><button class="menu">Keluar</button>
  </form>
</aside>
