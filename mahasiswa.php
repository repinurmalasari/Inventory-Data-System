<?php
session_start();
// membatasi halaman sebelum login
if (!isset($_SESSION['login'])) {
    echo "<script>
            alert('Login dulu');
            document.location.href = 'login.php';
          </script>";
    exit;
}
// membatasi halaman sesuai user login
if ($_SESSION['level'] != 1 and $_SESSION["level"] != 3) {
    echo "<script>
            alert('Perhatian anda tidak punya hak akses');
            document.location.href = 'crud-modal.php';
          </script>";
    exit;
}

$title = 'Daftar Mahasiswa';
include 'layout/header.php';

// Ambil tabel mahasiswa
$data_mahasiswa = select("SELECT * FROM mahasiswa ORDER BY id_mahasiswa DESC");

// Hitung prodi dan gender dari data mahasiswa yang sudah diambil (tanpa query GROUP BY)
$prodi_count = [];
$gender_count = [];

if ($data_mahasiswa && is_array($data_mahasiswa)) {
    foreach ($data_mahasiswa as $mhs) {
        // Hitung per prodi
        $p = $mhs['prodi'] ?? 'Tidak Diisi';
        if (!empty($p)) {
            $prodi_count[$p] = ($prodi_count[$p] ?? 0) + 1;
        }
        
        // Hitung per gender - normalisasi agar konsisten
        $g = $mhs['jenis_kelamin'] ?? ($mhs['jk'] ?? 'Tidak Diisi');
        if (!empty($g)) {
            // Normalisasi: ubah ke lowercase dan capitalize first letter
            $g = ucfirst(strtolower(trim($g)));
            // Standarisasi: "Laki-laki" dan "Perempuan"
            if (strpos(strtolower($g), 'laki') !== false) {
                $g = 'Laki-laki';
            } elseif (strpos(strtolower($g), 'perempuan') !== false) {
                $g = 'Perempuan';
            }
            
            $gender_count[$g] = ($gender_count[$g] ?? 0) + 1;
        }
    }
}

// Format untuk Chart.js
$prodi = array_keys($prodi_count);
$total = array_values($prodi_count);

$gender = array_keys($gender_count);
$gender_values = array_values($gender_count);
?>
<!-- Content Wrapper -->
<div class="content-wrapper">

    <!-- Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><i class="fas fa-user-graduate"></i> Data Mahasiswa</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item active">Data Mahasiswa</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- /Header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">

            <!-- ROW GRAFIK -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <!-- ================= GRAFIK ================= -->
                        <div class="card-header">
                            <h3 class="card-title">Grafik Data Mahasiswa</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5 class="mb-2">Per Prodi</h5>
                                    <div style="min-height:300px;">
                                        <canvas id="chartProdi" style="width:100%;height:280px;"></canvas>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="mb-2">Per Jenis Kelamin</h5>
                                    <div style="min-height:300px;">
                                        <canvas id="chartGender" style="width:100%;height:280px;"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- =========================================== -->
                    </div>
                </div>
            </div>
            <!-- /.ROW GRAFIK -->

            <!-- ROW TABEL -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Tabel Data Mahasiswa</h3>
                        </div>

                        <div class="card-body">

                            <a href="tambah-mahasiswa.php" class="btn btn-primary mb-3">
                                <i class="fas fa-plus-circle"></i> Tambah
                            </a>

                            <a href="download-excel-mahasiswa.php" class="btn btn-success mb-3">
                                 <i class="fas fa-file-excel"></i> Download Excel
                            </a>

                            <a href="download-pdf-mahasiswa.php" class="btn btn-danger mb-3">
                                <i class="fas fa-file-pdf"></i> Download PDF
                            </a>

                            <!-- TABLE -->
                            <table id="serverside" class="table table-bordered table-striped">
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
                                            <td><?= $mhs['nama']; ?></td>
                                            <td><?= $mhs['prodi']; ?></td>
                                            <td><?= $mhs['jk'] ?? $mhs['jenis_kelamin'] ?? '-'; ?></td>
                                            <td><?= $mhs['telepon']; ?></td>
                                            <td>
                                                <a href="detail-mahasiswa.php?id=<?= $mhs['id_mahasiswa']; ?>" class="btn btn-info btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="ubah-mahasiswa.php?id=<?= $mhs['id_mahasiswa']; ?>" class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="hapus-mahasiswa.php?id=<?= $mhs['id_mahasiswa']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>

                            </table>
                            <!-- /TABLE -->

                        </div>
                    </div>
                </div>
            </div>
            <!-- /.ROW TABEL -->

        </div>
    </section>
</div>

<!-- LOAD Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- SCRIPT UNTUK GRAFIK -->
<script>
// ======== GRAFIK BAR PRODI ========
const canvasProdi = document.getElementById('chartProdi');
if (canvasProdi) {
    const ctx = canvasProdi.getContext('2d');

    // gradient area fill
    const grad = ctx.createLinearGradient(0, 0, 0, 280);
    grad.addColorStop(0, 'rgba(54,162,235,0.45)');
    grad.addColorStop(1, 'rgba(54,162,235,0.05)');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($prodi); ?>,
            datasets: [{
                label: 'Jumlah Mahasiswa',
                data: <?= json_encode($total); ?>,
                backgroundColor: grad,
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 2,
                maxBarThickness: 48
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: true, position: 'top' }
            },
            scales: {
                x: { grid: { color: 'rgba(0,0,0,0.03)' } },
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.03)' } }
            }
        }
    });
}

// ======== GRAFIK DOUGHNUT GENDER ========
const canvasGender = document.getElementById('chartGender');
if (canvasGender) {
    const ctx = canvasGender.getContext('2d');
    
    // Warna untuk setiap label (Laki-laki=Biru, Perempuan=Pink, atau lainnya)
    const genderColors = {
        'Laki-laki': { bg: 'rgba(54, 162, 235, 0.6)', border: 'rgba(54, 162, 235, 1)' },
        'Perempuan': { bg: 'rgba(255, 105, 180, 0.6)', border: 'rgba(255, 105, 180, 1)' }
    };
    
    const labels = <?= json_encode($gender); ?>;
    const bgColors = [];
    const borderColors = [];
    
    labels.forEach(label => {
        if (genderColors[label]) {
            bgColors.push(genderColors[label].bg);
            borderColors.push(genderColors[label].border);
        } else {
            bgColors.push('rgba(200, 200, 200, 0.6)');
            borderColors.push('rgba(100, 100, 100, 1)');
        }
    });

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah',
                data: <?= json_encode($gender_values); ?>,
                backgroundColor: bgColors,
                borderColor: borderColors,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: true, position: 'top' }
            }
        }
    });
}
</script>

<?php include 'layout/footer.php'; ?>