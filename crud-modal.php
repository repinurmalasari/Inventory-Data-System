<?php 
session_start();

//membatasi halaman sebelum login
if (!isset($_SESSION['login'])) {
    echo "<script>
            alert('Login dulu');
            document.location.href = 'login.php';
          </script>";
    exit;
}

$title = 'Daftar Akun';

include 'layout/header.php';

// ambil data berdarkan user login
$data_akun = select("SELECT * FROM akun");

//tampil data berdasarkan user login
$id_akun = $_SESSION['id_akun'];
$data_bylogin = select("SELECT * FROM akun WHERE id_akun = $id_akun");

// Query untuk grafik akun per level
$level_count = [
    'Admin' => 0,
    'Operator Barang' => 0,
    'Operator Mahasiswa' => 0
];
foreach ($data_akun as $akun) {
    if ($akun['level'] == 1) $level_count['Admin']++;
    elseif ($akun['level'] == 2) $level_count['Operator Barang']++;
    elseif ($akun['level'] == 3) $level_count['Operator Mahasiswa']++;
}
$labels_akun = array_keys($level_count);
$data_akun_chart = array_values($level_count);
$labels_json = json_encode($labels_akun);
$data_json = json_encode($data_akun_chart);

// jika tombol tambah di tekan jalankan script berikut
if (isset($_POST['tambah'])) {
    if (create_akun($_POST) > 0) {
        echo "<script>
                alert('Data Akun Berhasil Ditambahkan');
                document.location.href = 'crud-modal.php';
              </script>";
    } else {
        echo "<script>
                alert('Data Akun Gagal Ditambahkan');
                document.location.href = 'crud-modal.php';
              </script>";
    }
}

// jika tombol ubah di tekan jalankan script berikut
if (isset($_POST['ubah'])) {
    if (update_akun($_POST) > 0) {
        echo "<script>
                alert('Data Akun Berhasil Diubah');
                document.location.href = 'crud-modal.php';
              </script>";
    } else {
        echo "<script>
                alert('Data Akun Gagal Diubah');
                document.location.href = 'crud-modal.php';
              </script>";
    }
}

?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><i class="fas fa-user-cog"></i> Data Akun</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item active">Data Akun</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content --> 
    <section class="content">
        <div class="container-fluid">

            <!-- Grafik Akun per Level -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header"><b>Grafik Akun per Level</b></div>
                        <div class="card-body">
                            <div class="row">
                                <!-- Grafik Bar -->
                                <div class="col-md-6">
                                    <h5 class="text-center mb-3">Jumlah Akun</h5>
                                    <div style="position: relative; height: 280px;">
                                        <canvas id="chartAkunBar"></canvas>
                                    </div>
                                </div>
                                <!-- Grafik Pie -->
                                <div class="col-md-6">
                                    <h5 class="text-center mb-3">Persentase Akun</h5>
                                    <div style="position: relative; height: 280px;">
                                        <canvas id="chartAkunPie"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Tabel Data Akun</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <?php if ($_SESSION['level'] == 1) : ?>
                            <button type="button" class="btn btn-primary mb-3" data-toggle="modal" 
                            data-target="#ModalTambah"><i class="fas fa-plus-circle"></i> Tambah</button>
                            <?php endif; ?>

                            <table id="example" class="table table-bordered table-striped mt-3">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Password</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php $no = 1; ?>
                                <!-- tampil seluruh data -->
                                <?php if ($_SESSION['level'] == 1) : ?>   
                                    <?php foreach ($data_akun as $akun) : ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= $akun['nama']; ?></td>
                                        <td><?= $akun['username']; ?></td>
                                        <td><?= $akun['email']; ?></td>
                                        <td>Password Ter-enkripsi</td>
                                        <td class="text-center align-middle">
                                            <button type="button" class="btn btn-success btn-sm" data-toggle="modal" 
                                            data-target="#ModalUbah<?= $akun['id_akun']; ?>" title="Ubah">
                                                <i class="fas fa-edit"></i> Ubah
                                            </button>

                                            <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" 
                                            data-target="#ModalHapus<?= $akun['id_akun']; ?>" title="Hapus">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <!-- tampil data berdasarkan user login -->
                                    <?php foreach ($data_bylogin as $akun) : ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= $akun['nama']; ?></td>
                                        <td><?= $akun['username']; ?></td>
                                        <td><?= $akun['email']; ?></td>
                                        <td>Password Ter-enkripsi</td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-success mb-1" data-toggle="modal" 
                                            data-target="#ModalUbah<?= $akun['id_akun']; ?>">Ubah</button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

    <!-- Modal Tambah -->
<div class="modal fade" id="ModalTambah" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="exampleModalLabel">Tambah Akun</h5>
       <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
    <form action="" method="post">
    <div class="mb-3">
      <label for="nama">Nama</label>
      <input type="text" name="nama" id="nama" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="username">Username</label>
      <input type="text" name="username" id="username" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="email">Email</label>
      <input type="email" name="email" id="email" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="password">Password</label>
      <input type="password" name="password" id="password" class="form-control" required minlength="6">
    </div>

    <div class="mb-3">
        <label for="level">Level</label>
        <select name="level" id="level" class="form-control" required>
        <option value="1">Admin</option>
        <option value="2">Operator Barang</option>
        <option value="3">Operator Mahasiswa</option>
    </select>
    </div>
    </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Kembali</button>
        <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
      </div>
      </form>
    </div>
  </div>
</div>

<?php foreach ($data_akun as $akun) : ?>
   <!-- Modal Ubah -->
<div class="modal fade" id="ModalUbah<?= $akun['id_akun']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="exampleModalLabel">Ubah Akun</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span></button>
      </div>

      <form action="" method="post">
      <div class="modal-body">

    <input type="hidden" name="id_akun" value="<?= $akun['id_akun']; ?>">

    <div class="mb-3">
      <label for="nama">Nama</label>
      <input type="text" name="nama" id="nama" class="form-control" value="<?= $akun['nama']; ?>" required>
    </div>

    <div class="mb-3">
      <label for="username">Username</label>
      <input type="text" name="username" id="username" class="form-control" value="<?= $akun['username']; ?>" required>
    </div>

    <div class="mb-3">
      <label for="email">Email</label>
      <input type="email" name="email" id="email" class="form-control" value="<?= $akun['email']; ?>" required>
    </div>

    <div class="mb-3">
      <label for="password">Password <small>(Masukkan password baru/lama)</small></label>
      <input type="password" name="password" id="password" class="form-control" required minlength="6">
    </div>

    <?php if ($_SESSION['level'] == 1) : ?>
    <div class="mb-3">
        <label for="level">Level</label>
        <select name="level" id="level" class="form-control" required>
        <?php $level = $akun['level']; ?>
        <option value="1" <?= $level == '1' ? 'selected' : null ?>>Admin</option>
        <option value="2" <?= $level == '2' ? 'selected' : null ?>>Operator Barang</option>
        <option value="3" <?= $level == '3' ? 'selected' : null ?>>Operator Mahasiswa</option>
    </select>
    </div>
    <?php else : ?>
        <input type="hidden" name="level" value="<?= $akun['level']; ?>">
    <?php endif; ?>
</div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Kembali</button>
        <button type="submit" name="ubah" class="btn btn-primary">Ubah</button>
      </div>
      </form>
    </div>
  </div>
</div>
<?php endforeach; ?>

<?php foreach ($data_akun as $akun) : ?>
    <!-- Modal Hapus -->
    <div class="modal fade" id="ModalHapus<?= $akun['id_akun']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="exampleModalLabel">Hapus Akun</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
      
        <p>Yakin Ingin Menghapus Data Akun : <?= $akun['nama']; ?> ?</p>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <a href="hapus-akun.php?id_akun=<?= $akun['id_akun']; ?>" class="btn btn-danger">Hapus</a>
      </div>
    </div>
  </div>
</div>
<?php endforeach; ?>

<!-- Library Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Data untuk grafik
const labels = <?= $labels_json ?>;
const data = <?= $data_json ?>;

// Grafik Bar
new Chart(document.getElementById("chartAkunBar"), {
    type: "bar",
    data: {
        labels: labels,
        datasets: [{
            label: "Jumlah Akun",
            data: data,
            backgroundColor: [
                'rgba(54, 162, 235, 0.6)',
                'rgba(255, 206, 86, 0.6)',
                'rgba(255, 99, 132, 0.6)'
            ],
            borderColor: [
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(255, 99, 132, 1)'
            ],
            borderWidth: 1
        }]
    },
    options: { 
        responsive: true,
        maintainAspectRatio: false
    }
});

// Grafik Pie
new Chart(document.getElementById("chartAkunPie"), {
    type: "pie",
    data: {
        labels: labels,
        datasets: [{
            label: "Persentase Akun",
            data: data,
            backgroundColor: [
                'rgba(54, 162, 235, 0.6)',
                'rgba(255, 206, 86, 0.6)',
                'rgba(255, 99, 132, 0.6)'
            ],
            borderColor: [
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(255, 99, 132, 1)'
            ],
            borderWidth: 1
        }]
    },
    options: { 
        responsive: true,
        maintainAspectRatio: false
    }
});
</script>

<?php include 'layout/footer.php'; ?>