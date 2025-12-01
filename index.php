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

//membatasi halaman sesuai user login
$allowed_levels = array(1, 2, 3);
if (!in_array($_SESSION['level'], $allowed_levels)) {
    echo "<script>
            alert('Perhatian anda tidak punya hak akses');
            document.location.href = 'crud-modal.php';
          </script>";
    exit;
}// Set judul berdasarkan level user
if ($_SESSION['level'] == 3) {
    $title = "Dashboard Mahasiswa";
} else {
    $title = "Dashboard";
}

include 'layout/header.php';

// === HANDLE FILTER DATA ===
if (isset($_POST['filter'])) {
    $_SESSION['tgl_awal'] = $_POST['tgl_awal'];
    $_SESSION['tgl_akhir'] = $_POST['tgl_akhir'];
}

if (isset($_POST['reset_filter'])) {
    unset($_SESSION['tgl_awal']);
    unset($_SESSION['tgl_akhir']);
}

// === FILTERING BERDASARKAN TANGGAL ===
if (isset($_SESSION['tgl_awal']) && isset($_SESSION['tgl_akhir']) && $_SESSION['level'] != 3) {
    $tgl_awal  = date('Y-m-d 00:00:00', strtotime($_SESSION['tgl_awal']));
    $tgl_akhir = date('Y-m-d 23:59:59', strtotime($_SESSION['tgl_akhir']));
    
    $data_table = select("SELECT * FROM barang WHERE tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir' ORDER BY id_barang DESC");
    
    $jumlahData = count($data_table);
    $halamanAktif = 1;
    $jumlahHalaman = 1;
} else {
    // Default tanpa filter (pagination aktif)
    $jumlahDataPerHalaman = 2;
    $jumlahData  = count(select("SELECT * FROM barang"));
    $jumlahHalaman = ceil($jumlahData / $jumlahDataPerHalaman);
    $halamanAktif = (isset($_GET['halaman'])) ? $_GET['halaman'] : 1;
    $awalData = ($jumlahDataPerHalaman * $halamanAktif) - $jumlahDataPerHalaman;

    if ($_SESSION['level'] == 3) {
        $data_table = select("SELECT * FROM mahasiswa ORDER BY id_mahasiswa DESC LIMIT $awalData, $jumlahDataPerHalaman");
    } else {
        $data_table = select("SELECT * FROM barang ORDER BY id_barang DESC LIMIT $awalData, $jumlahDataPerHalaman");
    }
}

// Alias untuk kompatibilitas dengan template
$data_barang = $data_table;
$data_mahasiswa = $data_table;

  // ====== GRAFIK RINGKASAN (jumlah) ======
  $cnt_barang = count(select("SELECT * FROM barang"));
  $cnt_mahasiswa = count(select("SELECT * FROM mahasiswa"));
  $cnt_pegawai = count(select("SELECT * FROM pegawai"));
  $cnt_akun = count(select("SELECT * FROM akun"));
  // =======================================

?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard </h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item active"><a href="index2.php">
                 <?php 
                  // Level 3 = Operator Mahasiswa
                  if($_SESSION['level'] == '3') {
                      echo 'Data Mahasiswa';
                  } else {
                      echo 'Data Barang';
                  }
                  ?>
              </a></li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-info">
              <div class="inner">
                <h3><?php echo $cnt_barang; ?></h3>

                <p>Data Barang</p>
              </div>
              <div class="icon">
                <i class="fas fa-box"></i>
              </div>
              <a href="index2.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-success">
              <div class="inner">
                <h3><?php echo $cnt_mahasiswa; ?></h3>

                <p>Data Mahasiswa</p>
              </div>
              <div class="icon">
                <i class="fas fa-graduation-cap"></i>
              </div>
              <a href="mahasiswa.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-warning">
              <div class="inner">
                <h3><?php echo $cnt_pegawai; ?></h3>

                <p>Data Pegawai</p>
              </div>
              <div class="icon">
                <i class="fas fa-users"></i>
              </div>
              <a href="pegawai.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-danger">
              <div class="inner">
                <h3><?php echo $cnt_akun; ?></h3>

                <p>Data Akun</p>
              </div>
              <div class="icon">
                <i class="fas fa-user-circle"></i>
              </div>
              <a href="crud-modal.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
        </div>
        <!-- /.row -->

        <!-- Ringkasan Grafik -->
        <div class="row">
          <div class="col-12">
            <div class="card card-info">
              <div class="card-header">
                <h3 class="card-title"><i class="fas fa-chart-line"></i> Grafik Ringkasan</h3>
              </div>
              <div class="card-body" style="min-height:360px;">
                <canvas id="summaryChart" style="width:100%;height:320px;"></canvas>
              </div>
            </div>
          </div>
        </div>
        <!-- /.Ringkasan Grafik -->


        <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">
                  <?php echo ($_SESSION['level'] == 3) ? 'Tabel Data Mahasiswa' : 'Tabel Data Barang'; ?>
                </h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <?php if ($_SESSION['level'] == 3) : ?>
                  <!-- TABEL MAHASISWA -->
                  <a href="tambah-mahasiswa.php" class="btn btn-primary btn-sm mb-2"><i class="fas fa-plus"></i> Tambah Mahasiswa</a>

                  <button type="button" class="btn btn-success btn-sm mb-2" data-toggle="modal" data-target="#ModalFilter">
                  <i class="fas fa-search"></i> Filter Data
                  </button>

                   <table class="table table-bordered table-hover" >
                  <thead>
                  <tr>
                      <th>No</th>
                      <th>Nama</th>
                      <th>Prodi</th>
                      <th>Jenis Kelamin</th>
                      <th>Telepon</th>
                      <th>Aksi</th>
                  </tr>
              </thead>
              <tbody>
                  <?php $no = 1; ?>
                  <?php foreach ($data_mahasiswa as $mhs) : ?>
                  <tr>
                      <td><?= $no++; ?></td>
                      <td><?= $mhs['nama'] ?? '-'; ?></td>
                      <td><?= $mhs['prodi'] ?? '-'; ?></td>
                      <td><?= $mhs['jenis_kelamin'] ?? $mhs['jk'] ?? '-'; ?></td>
                      <td><?= $mhs['telepon'] ?? '-'; ?></td>
                      <td class="text-center align-middle">
                          <a href="ubah-mahasiswa.php?id=<?= $mhs['id_mahasiswa']; ?>" 
                             class="btn btn-success btn-sm" 
                             title="Ubah">
                              <i class="fas fa-edit"></i> Ubah
                          </a>
                          <a href="hapus-mahasiswa.php?id=<?= $mhs['id_mahasiswa']; ?>" 
                             class="btn btn-danger btn-sm" 
                             onclick="return confirm('Yakin Data Mahasiswa Akan Dihapus?');"
                             title="Hapus">
                              <i class="fas fa-trash"></i> Hapus
                          </a>
                      </td>
                  </tr>
                  <?php endforeach; ?>
                  </tbody>
                  </table>
                <?php else : ?>
                  <!-- TABEL BARANG -->
                  <a href="tambah-barang.php" class="btn btn-primary btn-sm mb-2"><i class="fas fa-plus"></i> Tambah Barang</a>

                  <button type="button" class="btn btn-success btn-sm mb-2" data-toggle="modal" data-target="#ModalFilter">
                  <i class="fas fa-search"></i> Filter Data
                  </button>

                   <table class="table table-bordered table-hover" >
                  <thead>
                  <tr>
                      <th>No</th>
                      <th>Nama</th>
                      <th>Jumlah</th>
                      <th>Harga</th>
                      <th>Barcode</th>
                      <th>Tanggal</th>
                      <th>Aksi</th>
                  </tr>
              </thead>
              <tbody>
                  <?php $no = 1; ?>
                  <?php foreach ($data_barang as $barang) : ?>
                  <tr>
                      <td><?= $no++; ?></td>
                      <td><?= $barang['nama']; ?></td>
                      <td><?= $barang['jumlah']; ?></td>
                      <td>Rp. <?= number_format($barang['harga'], 0, ',', '.'); ?></td>
                      <td width="15%" class="text-center">
                          <img alt="barcode" src="barcode.php?codetype=Code128&size=15&text=<?= $barang['barcode']; ?>&
                          print=true" />
                      </td>
                       <td><?= date("d/m/Y | H:i:s", strtotime($barang['tanggal'])); ?></td>
                      <td class="text-center align-middle">
                          <a href="ubah-barang.php?id_barang=<?= $barang['id_barang']; ?>" 
                             class="btn btn-success btn-sm" 
                             title="Ubah">
                              <i class="fas fa-edit"></i> Ubah
                          </a>
                          <a href="hapus-barang.php?id_barang=<?= $barang['id_barang']; ?>" 
                             class="btn btn-danger btn-sm" 
                             onclick="return confirm('Yakin Data Barang Akan Dihapus?');"
                             title="Hapus">
                              <i class="fas fa-trash"></i> Hapus
                          </a>
                      </td>
                  </tr>
                  <?php endforeach; ?>
                  </tbody>
                  </table>
                <?php endif; ?>

<!-- Filter Modal -->
<div class="mt-2 justify-content-end d-flex">
<nav aria-label="Page navigation example">
  <ul class="pagination">
    <?php if ($halamanAktif > 1) : ?>
    <li class="page-item">
      <a class="page-link" href="?halaman=<?= $halamanAktif - 1 ?>" aria-label="Previous">
        <span aria-hidden="true">&laquo;</span>
      </a>
    </li>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $jumlahHalaman; $i++) : ?>
        <?php if ($i == $halamanAktif) : ?>
    <li class="page-item"><a class="page-link" href="?halaman=<?= $i; ?>"><?= $i; ?></a></li>
    <?php else : ?>
        <li class="page-item"><a class="page-link" href="?halaman=<?= $i; ?>"><?= $i; ?></a></li>
    <?php endif; ?>
<?php endfor; ?>

<?php if ($halamanAktif < $jumlahHalaman) : ?>
    <li class="page-item">
        <a class="page-link" href="?halaman=<?= $halamanAktif + 1 ?>" aria-label="Next">
            <span aria-hidden="true">&raquo;</span>
        </a>
    </li>
<?php endif; ?>
      </a>
    </li>
  </ul>
</nav>
</div>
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
</section>
<!-- /.content -->
</div>

<!-- Modal Filter -->
<div class="modal fade" id="ModalFilter" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="exampleModalLabel"><i class="fas fa-search"></i> Filter Data</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
    <form action="" method="post">
        <div class="form-group">
            <label for="tgl_awal">Tanggal Awal</label>
            <input type="date" name="tgl_awal" id="tgl_awal" class="form-control">
        </div>
            
        <div class="form-group">
            <label for="tgl_akhir">Tanggal Akhir</label>
            <input type="date" name="tgl_akhir" id="tgl_akhir" class="form-control">
        </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary btn-sm" name="filter">Submit</button>
      </div>
      </form>
    </div>
  </div>
</div>
</div>

  <?php include 'layout/footer.php'; ?>

  <!-- Load Chart.js dari CDN -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const canvas = document.getElementById('summaryChart');
    if (canvas) {
      const ctx = canvas.getContext('2d');

      // Gradient modern untuk area bawah garis
      const gradient = ctx.createLinearGradient(0, 0, 0, 320);
      gradient.addColorStop(0, 'rgba(54,162,235,0.45)');
      gradient.addColorStop(1, 'rgba(54,162,235,0.03)');

      const labels = ['Barang','Mahasiswa','Pegawai','Akun'];
      const values = [<?= $cnt_barang; ?>, <?= $cnt_mahasiswa; ?>, <?= $cnt_pegawai; ?>, <?= $cnt_akun; ?>];

      new Chart(ctx, {
        type: 'line',
        data: {
          labels: labels,
          datasets: [{
            label: 'Jumlah',
            data: values,
            fill: true,
            backgroundColor: gradient,
            borderColor: 'rgba(54,162,235,1)',
            tension: 0.35,
            borderWidth: 2,
            pointRadius: 6,
            pointHoverRadius: 8,
            pointBackgroundColor: [
              'rgba(54,162,235,1)',
              'rgba(255,99,132,1)',
              'rgba(255,206,86,1)',
              'rgba(75,192,192,1)'
            ],
            pointBorderWidth: 2
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: true,
              position: 'top',
              labels: { usePointStyle: true, padding: 16 }
            },
            tooltip: {
              mode: 'index',
              intersect: false
            }
          },
          interaction: { mode: 'nearest', axis: 'x', intersect: false },
          scales: {
            x: {
              grid: { color: 'rgba(0,0,0,0.03)' },
              ticks: { padding: 8 }
            },
            y: {
              beginAtZero: true,
              grid: { color: 'rgba(0,0,0,0.03)' },
              ticks: { padding: 8 }
            }
          },
          layout: { padding: { left: 8, right: 8, top: 8, bottom: 8 } }
        }
      });
    }
  </script>
