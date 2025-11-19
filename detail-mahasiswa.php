<?php

session_start();

$title = 'Detail Mahasiswa';

include 'layout/header.php';


//mengambil id mahasiswa dari URL
$id_mahasiswa = $_GET['id_mahasiswa'];

//menampilkan data mahasiswa
$data_mahasiswa = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0];

?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<div class="container mt-5">
        <h1>Data <?= $data_mahasiswa['nama']; ?></h1>
        <hr>

        <table class="table table-bordered table-striped mt-3" >
            <tr>
                <td>Nama</td>
                <td>: <?= $data_mahasiswa['nama']; ?></td>
            </tr>

            <tr>
                <td>Program Studi</td>
                <td>: <?= $data_mahasiswa['prodi']; ?></td>
            </tr>

            <tr>
                <td>Jenis Kelamin</td>
                <td>: <?= $data_mahasiswa['jk']; ?></td>
            </tr>

            <tr>
                <td>Telepon</td>
                <td>: <?= $data_mahasiswa['telepon']; ?></td>
            </tr>

            <tr>
                <td>Alamat</td>
                <td>: <?= $data_mahasiswa['alamat']; ?></td>
            </tr>

            <tr>
                <td>Email</td>
                <td>: <?= $data_mahasiswa['email']; ?></td>
            </tr>

            <tr>
                <td width="50%">Foto</td>
                <td>
                    <a href="assets/img/<?= $data_mahasiswa['foto']?>">
                        <img src="assets/img/<?= $data_mahasiswa['foto']; ?>" alt="foto" width="50%">
                    </a>
                </td>
            </tr>
    </table>


    <a href="mahasiswa.php" class="btn btn-secondary btn-sm" style="float:right ;">Kembali</a>
</div>
</div>
<!-- /.content-wrapper -->

<?php include 'layout/footer.php'; ?>