<?php

include "controller.php";
include "database.php";

// ambil data barang untuk halaman yang membutuhkan (kompatibilitas dengan template)
if (isset($_SESSION['level']) && $_SESSION['level'] == 3) {
    $data_barang = select("SELECT * FROM mahasiswa ORDER BY id_mahasiswa DESC");
} else {
    $data_barang = select("SELECT * FROM barang ORDER BY tanggal DESC");
}