<?php 
session_start();
//membatasi halaman sebelum login
if (!isset($_SESSION['login'])) {
    echo "<script>
            document.location.href = 'login.php';
          </script>";
    exit;
}
$title = 'Tambah Data Barang';
include 'layout/header.php';
if(isset($_POST['tambah'])) {
    if (create_barang($_POST) > 0 ) {
        echo "<script>
                alert('Data Barang Berhasil Ditambahkan');
                document.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Data Barang Gagal Ditambahkan');
                document.location.href = 'index.php';
              </script>";
    }
}
?>

<style>
    .card-custom {
        border-radius: 15px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        border: none;
    }
    .card-header-custom {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
        border-radius: 15px 15px 0 0 !important;
        padding: 20px;
    }
    .form-control:focus {
        border-color: #17a2b8;
        box-shadow: 0 0 0 0.2rem rgba(23, 162, 184, 0.25);
    }
    .btn-custom {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        border: none;
        padding: 10px 30px;
        border-radius: 25px;
        transition: all 0.3s ease;
    }
    .btn-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(23, 162, 184, 0.4);
    }
    .btn-secondary-custom {
        background: #6c757d;
        border: none;
        padding: 10px 30px;
        border-radius: 25px;
        transition: all 0.3s ease;
        color: white;
    }
    .btn-secondary-custom:hover {
        background: #5a6268;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(108, 117, 125, 0.4);
        color: white;
    }
    .form-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 8px;
    }
    .form-control {
        border-radius: 10px;
        padding: 12px 15px;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
    }
    .input-icon {
        position: relative;
    }
    .input-icon i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #17a2b8;
    }
    .input-icon input {
        padding-left: 45px;
    }
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="card card-custom">
                    <div class="card-header card-header-custom">
                        <h3 class="mb-0">
                            <i class="fas fa-box mr-2"></i>Tambah Data Barang
                        </h3>
                        <small>Isi form di bawah untuk menambahkan data barang baru</small>
                    </div>
                    <div class="card-body p-4">
                        <form action="" method="post">
                            <div class="mb-4">
                                <label for="nama" class="form-label">
                                    <i class="fas fa-box mr-2"></i>Nama Barang
                                </label>
                                    <input type="text" class="form-control" id="nama" name="nama" 
                                           placeholder="Masukkan nama barang..." required>
                            </div>

                            <div class="mb-4">
                                <label for="jumlah" class="form-label">
                                    <i class="fas fa-sort-numeric-up mr-2"></i>Jumlah Barang
                                </label>
                                    <input type="number" class="form-control" id="jumlah" name="jumlah" 
                                           placeholder="Masukkan jumlah barang..." required min="0">
                            </div>

                            <div class="mb-4">
                                <label for="harga" class="form-label">
                                    <i class="fas fa-money-bill-wave mr-2"></i>Harga Barang
                                </label>
                                    <input type="number" class="form-control" id="harga" name="harga" 
                                           placeholder="Masukkan harga barang..." required min="0">
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="index2.php" class="btn btn-secondary-custom">
                                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                                </a>
                                <button type="submit" name="tambah" class="btn btn-primary btn-custom">
                                    <i class="fas fa-save mr-2"></i>Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.content-wrapper -->

<?php include 'layout/footer.php'; ?>