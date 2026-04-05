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

$title = 'Detail Mahasiswa';
include 'layout/header.php';

//mengambil id mahasiswa dari URL
$id_mahasiswa = (int)$_GET['id_mahasiswa'];

//menampilkan data mahasiswa
$data_mahasiswa = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0];
?>

<style>
    .card-custom {
        border-radius: 15px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        border: none;
        background: white;
    }
    .card-header-custom {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
        border-radius: 15px 15px 0 0 !important;
        padding: 25px;
    }
    .btn-custom {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        border: none;
        padding: 12px 25px;
        border-radius: 25px;
        transition: all 0.3s ease;
        color: white;
        font-weight: 500;
        white-space: nowrap;
    }
    .btn-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(23, 162, 184, 0.4);
        color: white;
    }
    .btn-secondary-custom {
        background: #6c757d;
        border: none;
        padding: 12px 25px;
        border-radius: 25px;
        transition: all 0.3s ease;
        color: white;
        font-weight: 500;
        white-space: nowrap;
    }
    .btn-secondary-custom:hover {
        background: #5a6268;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(108, 117, 125, 0.4);
        color: white;
    }
    .btn-danger-custom {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        border: none;
        padding: 12px 25px;
        border-radius: 25px;
        transition: all 0.3s ease;
        color: white;
        font-weight: 500;
        white-space: nowrap;
    }
    .btn-danger-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
        color: white;
    }
    .detail-section {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
    }
    .section-title {
        color: #17a2b8;
        font-weight: 600;
        font-size: 16px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
        padding-bottom: 10px;
        border-bottom: 2px solid #17a2b8;
    }
    .section-title i {
        font-size: 20px;
    }
    .detail-item {
        display: flex;
        padding: 15px 0;
        border-bottom: 1px solid #e9ecef;
        align-items: center;
    }
    .detail-item:last-child {
        border-bottom: none;
    }
    .detail-label {
        font-weight: 600;
        color: #495057;
        min-width: 150px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .detail-label i {
        color: #17a2b8;
        font-size: 16px;
        width: 20px;
        text-align: center;
    }
    .detail-value {
        color: #6c757d;
        flex: 1;
    }
    .photo-container {
        text-align: center;
        padding: 20px;
    }
    .photo-frame {
        width: 100%;
        max-width: 250px;
        height: 250px;
        object-fit: cover;
        border-radius: 15px;
        border: 4px solid #17a2b8;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        margin: 0 auto;
        display: block;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .photo-frame:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
    }
    .photo-label {
        color: #17a2b8;
        font-weight: 600;
        margin-top: 15px;
        font-size: 14px;
    }
    .badge-custom {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
        padding: 8px 20px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 500;
    }
    
    /* Button Actions Container */
    .action-buttons {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    
    .action-buttons-right {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    
    /* Mobile Responsive */
    @media (max-width: 768px) {
        .detail-label {
            min-width: 120px;
            font-size: 14px;
        }
        .detail-value {
            font-size: 14px;
        }
        .card-header-custom h3 {
            font-size: 1.3rem;
        }
        .photo-frame {
            max-width: 200px;
            height: 200px;
        }
    }
    
    @media (max-width: 576px) {
        /* Stack buttons vertically on small screens */
        .action-buttons {
            flex-direction: column;
            align-items: stretch;
        }
        
        .action-buttons-right {
            width: 100%;
            flex-direction: column;
        }
        
        .btn-custom,
        .btn-secondary-custom,
        .btn-danger-custom {
            width: 100%;
            text-align: center;
            padding: 12px 20px;
            font-size: 14px;
        }
        
        .detail-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }
        
        .detail-label {
            min-width: auto;
            width: 100%;
        }
        
        .detail-value {
            width: 100%;
        }
        
        .card-header-custom {
            padding: 20px 15px;
        }
        
        .card-header-custom h3 {
            font-size: 1.1rem;
        }
        
        .card-header-custom small {
            font-size: 0.85rem;
        }
        
        .detail-section {
            padding: 15px;
        }
        
        .section-title {
            font-size: 14px;
        }
    }
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-11">
                <div class="card card-custom">
                    <div class="card-header card-header-custom">
                        <h3 class="mb-0">
                            <i class="fas fa-user-circle mr-2"></i>Detail Data Mahasiswa
                        </h3>
                        <small>Informasi lengkap data <?= $data_mahasiswa['nama']; ?></small>
                    </div>
                    <div class="card-body p-4 p-sm-3">
                        
                        <div class="row">
                            <!-- Foto Section -->
                            <div class="col-md-4 mb-4 mb-md-0">
                                <div class="detail-section h-100">
                                    <div class="photo-container">
                                        <a href="assets/img/<?= $data_mahasiswa['foto']; ?>" target="_blank">
                                            <img src="assets/img/<?= $data_mahasiswa['foto']; ?>" 
                                                 alt="Foto <?= $data_mahasiswa['nama']; ?>" 
                                                 class="photo-frame">
                                        </a>
                                        <div class="photo-label">
                                            <i class="fas fa-camera mr-2"></i>Foto Mahasiswa
                                        </div>
                                        <small class="text-muted d-block mt-2">
                                            <i class="fas fa-info-circle mr-1"></i>Klik untuk memperbesar
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <!-- Data Section -->
                            <div class="col-md-8">
                                <!-- Data Pribadi -->
                                <div class="detail-section">
                                    <div class="section-title">
                                        <i class="fas fa-user"></i> Data Pribadi
                                    </div>
                                    
                                    <div class="detail-item">
                                        <div class="detail-label">
                                            <i class="fas fa-id-card"></i>
                                            <span>Nama Lengkap</span>
                                        </div>
                                        <div class="detail-value">
                                            <strong><?= $data_mahasiswa['nama']; ?></strong>
                                        </div>
                                    </div>

                                    <div class="detail-item">
                                        <div class="detail-label">
                                            <i class="fas fa-restroom"></i>
                                            <span>Jenis Kelamin</span>
                                        </div>
                                        <div class="detail-value">
                                            <?= $data_mahasiswa['jk']; ?>
                                        </div>
                                    </div>

                                    <div class="detail-item">
                                        <div class="detail-label">
                                            <i class="fas fa-phone"></i>
                                            <span>Nomor Telepon</span>
                                        </div>
                                        <div class="detail-value">
                                            <?= $data_mahasiswa['telepon']; ?>
                                        </div>
                                    </div>

                                    <div class="detail-item">
                                        <div class="detail-label">
                                            <i class="fas fa-envelope"></i>
                                            <span>Email</span>
                                        </div>
                                        <div class="detail-value">
                                            <?= $data_mahasiswa['email']; ?>
                                        </div>
                                    </div>
                                    
                                    <div class="detail-item">
                                        <div class="detail-label">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <span>Alamat</span>
                                        </div>
                                        <div class="table-responsive">
                                        <div class="detail-value">
                                            <?= $data_mahasiswa['alamat']; ?>
                                        </div>
                                    </div>
                                </div>
                                </div>

                                <!-- Data Akademik -->
                                <div class="detail-section">
                                    <div class="section-title">
                                        <i class="fas fa-graduation-cap"></i> Data Akademik
                                    </div>
                                    
                                    <div class="detail-item">
                                        <div class="detail-label">
                                            <i class="fas fa-book-open"></i>
                                            <span>Program Studi</span>
                                        </div>
                                        <div class="detail-value">
                                            <span class="badge-custom"><?= $data_mahasiswa['prodi']; ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="detail-section mt-4">
                            <div class="action-buttons">
                                <a href="mahasiswa.php" class="btn btn-secondary-custom">
                                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.content-wrapper -->

<?php include 'layout/footer.php'; ?>