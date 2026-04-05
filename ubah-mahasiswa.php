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

$title = 'Ubah Mahasiswa';

include 'layout/header.php'; 

//check apakah tombol ubah sudah ditekan
if(isset($_POST['ubah'])) {
    $res = update_mahasiswa($_POST);
    if ($res === -1) {
        echo "<script>
                alert('Format File Tidak Valid');
                document.location.href = 'ubah-mahasiswa.php?id_mahasiswa={$_POST['id_mahasiswa']}';
              </script>";
    } elseif ($res > 0) {
        echo "<script>
                alert('Data Mahasiswa Berhasil Diubah');
                document.location.href = 'mahasiswa.php';
              </script>";
    } else {
        echo "<script>
                alert('Data Mahasiswa Gagal Diubah');
                document.location.href = 'mahasiswa.php';
              </script>";
    }
}

//ambil id mahasiswa dari url
$id_mahasiswa = (int)$_GET['id_mahasiswa'];

//query ambil data mahasiswa
$mahasiswa = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0];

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
    .form-control:focus, .form-select:focus {
        border-color: #17a2b8;
        box-shadow: 0 0 0 0.2rem rgba(23, 162, 184, 0.25);
    }
    .btn-custom {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        border: none;
        padding: 12px 35px;
        border-radius: 25px;
        transition: all 0.3s ease;
        color: white;
        font-weight: 500;
    }
    .btn-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(23, 162, 184, 0.4);
        color: white;
    }
    .btn-secondary-custom {
        background: #6c757d;
        border: none;
        padding: 12px 35px;
        border-radius: 25px;
        transition: all 0.3s ease;
        color: white;
        font-weight: 500;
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
        font-size: 14px;
    }
    .form-control, .form-select {
        border-radius: 10px;
        padding: 12px 15px;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
        text-align: center;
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
        font-size: 16px;
    }
    .input-icon input,
    .input-icon select,
    .input-icon textarea {
        padding-left: 45px;
    }
    .form-section {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
    }
    .section-title {
        color: #17a2b8;
        font-weight: 600;
        font-size: 16px;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .section-title i {
        font-size: 20px;
    }
    .preview-container {
        text-align: center;
        margin-top: 15px;
    }
    .img-preview {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 15px;
        border: 3px solid #17a2b8;
        display: block;
        margin: 0 auto;
    }
    .upload-area {
        border: 2px dashed #17a2b8;
        border-radius: 10px;
        padding: 30px;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
        background: #f8f9fa;
    }
    .upload-area:hover {
        background: #e9f7f9;
        border-color: #138496;
    }
    .upload-area i {
        font-size: 48px;
        color: #17a2b8;
    }
    .upload-text {
        color: #17a2b8;
        font-weight: 500;
        margin-top: 10px;
    }
    .current-photo-label {
        font-size: 12px;
        color: #6c757d;
        margin-top: 10px;
        display: block;
    }
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-md-11">
                <div class="card card-custom">
                    <div class="card-header card-header-custom">
                        <h3 class="mb-0">
                            <i class="fas fa-user-edit mr-2"></i>Ubah Data Mahasiswa
                        </h3>
                        <small>Edit form di bawah untuk mengubah data mahasiswa</small>
                    </div>
                    <div class="card-body p-4">
                        <form action="" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="id_mahasiswa" value="<?= $mahasiswa['id_mahasiswa']; ?>">
                            <input type="hidden" name="fotoLama" value="<?= $mahasiswa['foto']; ?>">
                            
                            <!-- Data Pribadi Section -->
                            <div class="form-section">
                                <div class="section-title">
                                    <i class="fas fa-user"></i> Data Pribadi
                                </div>
                                
                                <div class="mb-4">
                                    <label for="nama" class="form-label">
                                        <i class="fas fa-id-card mr-2"></i>Nama Lengkap
                                    </label>
                                    <input type="text" class="form-control" id="nama" name="nama" 
                                           placeholder="Masukkan nama lengkap mahasiswa..." 
                                           value="<?= $mahasiswa['nama']; ?>" required>
                                </div>

                                <div class="row">
                                    <div class="mb-4 col-md-6">
                                        <label for="jk" class="form-label">
                                            <i class="fas fa-restroom mr-2"></i>Jenis Kelamin
                                        </label>
                                        <select name="jk" id="jk" class="form-select" required>
                                            <?php $jk = $mahasiswa['jk']; ?>
                                            <option value="">-- Pilih Jenis Kelamin --</option>
                                            <option value="Laki-laki" <?= $jk === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                                            <option value="Perempuan" <?= $jk === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                                        </select>
                                    </div>
                                    
                                    <div class="mb-4 col-md-6">
                                        <label for="telepon" class="form-label">
                                            <i class="fas fa-phone mr-2"></i>Nomor Telepon
                                        </label>
                                        <input type="number" class="form-control" id="telepon" name="telepon" 
                                               placeholder="Contoh: 081234567890..." 
                                               value="<?= $mahasiswa['telepon']; ?>" required>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="email" class="form-label">
                                        <i class="fas fa-envelope mr-2"></i>Email
                                    </label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           placeholder="contoh@email.com..." 
                                           value="<?= $mahasiswa['email']; ?>" required>
                                </div>

                                <div class="mb-4">
                                    <label for="alamat" class="form-label">
                                        <i class="fas fa-map-marker-alt mr-2"></i>Alamat
                                    </label>
                                    <textarea class="form-control" id="alamat" name="alamat" rows="3" 
                                              placeholder="Masukkan alamat lengkap..." required><?= $mahasiswa['alamat']; ?></textarea>
                                </div>
                            </div>

                            <!-- Data Akademik Section -->
                            <div class="form-section">
                                <div class="section-title">
                                    <i class="fas fa-graduation-cap"></i> Data Akademik
                                </div>
                                
                                <div class="mb-4">
                                    <label for="prodi" class="form-label">
                                        <i class="fas fa-book-open mr-2"></i>Program Studi
                                    </label>
                                    <div class="input-icon">
                                        <i class=""></i>
                                        <select name="prodi" id="prodi" class="form-select" required>
                                            <?php $prodi = $mahasiswa['prodi']; ?>
                                            <option value="">-- Pilih Program Studi --</option>
                                            <option value="Teknik Informatika" <?= $prodi === 'Teknik Informatika' ? 'selected' : '' ?>>Teknik Informatika</option>
                                            <option value="Teknik Mesin" <?= $prodi === 'Teknik Mesin' ? 'selected' : '' ?>>Teknik Mesin</option>
                                            <option value="Teknik Listrik" <?= $prodi === 'Teknik Listrik' ? 'selected' : '' ?>>Teknik Listrik</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Foto Section -->
                            <div class="form-section">
                                <div class="section-title">
                                    <i class="fas fa-camera"></i> Foto Mahasiswa
                                </div>
                                
                                <div class="mb-3">
                                    <label for="foto" class="upload-area" onclick="document.getElementById('foto').click()">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <div class="upload-text">Klik untuk upload foto baru</div>
                                        <small style="color: #6c757d;">Format: JPG, PNG (Max 2MB)</small>
                                    </label>
                                    <input type="file" class="form-control d-none" id="foto" name="foto" 
                                           accept="image/*" onchange="previewImg()">
                                </div>
                                
                                <div class="preview-container">
                                    <small class="current-photo-label">Foto Saat Ini:</small>
                                    <img src="assets/img/<?= $mahasiswa['foto']; ?>" alt="Preview" class="img-preview" id="imgPreview">
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="mahasiswa.php" class="btn btn-secondary-custom">
                                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                                </a>
                                <button type="submit" name="ubah" class="btn btn-custom">
                                    <i class="fas fa-edit mr-2"></i>Ubah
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

<script>
    function previewImg() {
        const foto = document.querySelector('#foto');
        const imgPreview = document.querySelector('#imgPreview');
        
        if (foto.files && foto.files[0]) {
            const fileFoto = new FileReader();
            fileFoto.readAsDataURL(foto.files[0]);
            fileFoto.onload = function(e) {
                imgPreview.src = e.target.result;
                imgPreview.style.display = 'block';
            }
        }
    }
</script>

<?php include 'layout/footer.php'; ?>