<?php

function pindah($halaman) {
    header("Location: index.php?page=" . $halaman);
    exit;
}

?>