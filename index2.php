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
if ($_SESSION['level'] != 1 and $_SESSION["level"] != 2) {
    echo "<script>
            alert('Perhatian anda tidak punya hak akses');
            document.location.href = 'crud-modal.php';
          </script>";
    exit;
}

$title = "Daftar Barang";

include 'layout/header.php'; 

// Ambil semua data barang untuk grafik
$data_barang_all = select("SELECT * FROM barang ORDER BY id_barang DESC");

// Hitung jumlah dan nilai per barang
$barang_names = [];
$barang_jumlah = [];
$barang_nilai = [];

if ($data_barang_all && is_array($data_barang_all)) {
    foreach ($data_barang_all as $item) {
        $barang_names[] = $item['nama'];
        $barang_jumlah[] = (int)$item['jumlah'];
        $barang_nilai[] = ((int)$item['harga'] * (int)$item['jumlah']);
    }
}

// Data untuk tabel (pagination bisa ditambahkan jika perlu)
$data_barang = $data_barang_all;

?>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><i class="fas fa-list"></i> Data Barang</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item active">Data Barang</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->

        <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Grafik Section -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"> Grafik Data Barang</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5 class="mb-2">Jumlah Barang</h5>
                                    <div style="min-height:300px;">
                                        <canvas id="chartJumlah" style="width:100%;height:280px;"></canvas>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="mb-2">Nilai Total Barang</h5>
                                    <div style="min-height:300px;">
                                        <canvas id="chartNilai" style="width:100%;height:280px;"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Section -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Tabel Data Barang</h3>
                        </div>
                        <!-- /.card-header -->
                            <div class="card-body">
                                <a href="tambah-barang.php" class="btn btn-primary mb-3">
                                    <i class="fas fa-plus-circle"></i> Tambah
                                </a>
                <table id="example" class="table table-bordered table-striped mt-3">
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

<!-- Script untuk Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Data dari PHP
const labels = <?= json_encode($barang_names); ?>;
const jumlahData = <?= json_encode($barang_jumlah); ?>;
const nilaiData = <?= json_encode($barang_nilai); ?>;

// Warna untuk chart
const colors = [
    'rgba(255, 99, 132, 0.6)',
    'rgba(54, 162, 235, 0.6)',
    'rgba(255, 206, 86, 0.6)',
    'rgba(75, 192, 192, 0.6)',
    'rgba(153, 102, 255, 0.6)',
    'rgba(255, 159, 64, 0.6)',
    'rgba(199, 199, 199, 0.6)',
    'rgba(83, 102, 255, 0.6)',
    'rgba(255, 99, 255, 0.6)',
    'rgba(99, 255, 132, 0.6)'
];

const borderColors = colors.map(c => c.replace('0.6', '1'));

// Extend colors jika barang lebih dari 10
while (colors.length < labels.length) {
    colors.push('rgba(' + Math.floor(Math.random()*255) + ',' + Math.floor(Math.random()*255) + ',' + Math.floor(Math.random()*255) + ', 0.6)');
    borderColors.push(colors[colors.length - 1].replace('0.6', '1'));
}

// Chart Jumlah Barang (Bar Chart)
const ctxJumlah = document.getElementById('chartJumlah').getContext('2d');
const chartJumlah = new Chart(ctxJumlah, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Jumlah',
            data: jumlahData,
            backgroundColor: colors,
            borderColor: borderColors,
            borderWidth: 2,
            maxBarThickness: 50
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'top'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(0,0,0,0.03)' }
            },
            x: {
                grid: { color: 'rgba(0,0,0,0.03)' }
            }
        }
    }
});

// Chart Nilai Barang (Doughnut Chart)
const ctxNilai = document.getElementById('chartNilai').getContext('2d');
const chartNilai = new Chart(ctxNilai, {
    type: 'doughnut',
    data: {
        labels: labels,
        datasets: [{
            label: 'Nilai (Rp)',
            data: nilaiData,
            backgroundColor: colors,
            borderColor: '#fff',
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'top'
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        let label = context.label || '';
                        if (label) {
                            label += ': ';
                        }
                        label += 'Rp. ' + context.parsed.toLocaleString('id-ID');
                        return label;
                    }
                }
            }
        }
    }
});
</script>

    <?php include 'layout/footer.php'; ?>