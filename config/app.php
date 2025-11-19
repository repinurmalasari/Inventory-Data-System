<?php

include "controller.php";
include "database.php";

// ambil data barang untuk halaman yang membutuhkan
$data_barang = select("SELECT * FROM barang ORDER BY tanggal DESC");