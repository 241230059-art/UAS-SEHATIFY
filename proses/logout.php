<?php
session_start();
require '../config/koneksi.php';
require '../includes/helpers.php';
cek_token();
session_destroy();
header('Location: ../index.php'); exit;
