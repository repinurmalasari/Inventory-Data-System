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
if ($_SESSION['level'] != 1 and $_SESSION["level"] != 2 and $_SESSION["level"] != 3) {
    echo "<script>
            alert('Perhatian anda tidak punya hak akses');
            document.location.href = 'crud-modal.php';
          </script>";
    exit;
}

$title = 'Daftar Pegawai';

include 'layout/header.php';

$data_pegawai = select("SELECT * FROM pegawai ORDER BY id_pegawai DESC");

// Query per jabatan
$grafik = select("SELECT jabatan, COUNT(*) AS total FROM pegawai GROUP BY jabatan");
$labels = [];
$data = [];
foreach ($grafik as $g) {
    $labels[] = $g['jabatan'];
    $data[] = $g['total'];
}
$labels_json = json_encode($labels);
$data_json   = json_encode($data);
?>

<!-- Content Wrapper -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><i class="fas fa-users"></i> Data Pegawai</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item active">Data Pegawai</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">

            <!-- Grafik dalam satu card -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header"><b>Grafik Pegawai per Jabatan</b></div>
                        <div class="card-body">
                            <div class="row">
                                <!-- Grafik Bar -->
                                <div class="col-md-6">
                                    <h5 class="text-center mb-3">Jumlah Pegawai</h5>
                                    <div style="position: relative; height: 280px;">
                                        <canvas id="chartJabatan"></canvas>
                                    </div>
                                </div>
                                <!-- Grafik Pie -->
                                <div class="col-md-6">
                                    <h5 class="text-center mb-3">Persentase Pegawai</h5>
                                    <div style="position: relative; height: 280px;">
                                        <canvas id="chartPersen"></canvas>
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
                            <h3 class="card-title">Tabel Data Pegawai</h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Jabatan</th>
                                        <th>Email</th>
                                        <th>Telepon</th>
                                        <th>Alamat</th>
                                    </tr>
                                </thead>
                                <tbody id="live_data"></tbody>
                            </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<!-- Library Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// AJAX realtime tabel
$('document').ready(function() {
    setInterval(function() {
        getPegawai()
    }, 2000)
});

function getPegawai() {
    $.ajax({
        url: "realtime-pegawai.php",
        type: "GET",
        success: function(response) {
            $('#live_data').html(response)
        }
    });
}

// Grafik
const labels = <?= $labels_json ?>;
const data = <?= $data_json ?>;

// Grafik Bar
new Chart(document.getElementById("chartJabatan"), {
    type: "bar",
    data: {
        labels: labels,
        datasets: [{
            label: "Jumlah Pegawai",
            data: data,
            backgroundColor: 'rgba(54, 162, 235, 0.6)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: { 
        responsive: true,
        maintainAspectRatio: false
    }
});

// Grafik Pie
new Chart(document.getElementById("chartPersen"), {
    type: "pie",
    data: {
        labels: labels,
        datasets: [{
            label: "Persentase Pegawai",
            data: data,
            backgroundColor: [
                'rgba(54, 162, 235, 0.6)',
                'rgba(255, 99, 132, 0.6)',
                'rgba(255, 159, 64, 0.6)',
                'rgba(75, 192, 192, 0.6)',
                'rgba(153, 102, 255, 0.6)'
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