<?php
session_start();

// Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader (Pastikan path ini benar)
require 'vendor/autoload.php';

// Membatasi halaman sebelum login
if (!isset($_SESSION['login'])) {
    echo "<script>
            alert('login dulu');
            document.location.href = 'login.php';
          </script>";
    exit;
}

// Ganti Judul
$title = 'Kirim Email';
include 'layout/header.php'; // Asumsikan header.php ada


// --- Bagian Logika Pengiriman Email ---
// Tombol submit di form HTML menggunakan name="tambah". Kita ganti logika PHP untuk menangkapnya.
if (isset($_POST['tambah'])) {
    $mail = new PHPMailer(true); // Buat instance PHPMailer

    // Ambil data dari form (Sesuaikan dengan nama input di HTML)
    $penerima = $_POST['email_penerima'];
    $subjek = $_POST['subject'];
    $pesan = $_POST['pesan'];

    try {
        // Konfigurasi Server (SMTP) - HARAP GANTI DENGAN KREDENSIAL ANDA
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; 
        $mail->SMTPAuth = true; 
        $mail->Username = 'noviasindi533@gmail.com'; 
        $mail->Password = 'aednnseneetdhmsk'; // tanpa spasi agar aman
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; 
        $mail->Port = 465;

        // Penerima
        $mail->setFrom('noviasindi533@gmail.com', 'Admin Aplikasi');
        $mail->addAddress($penerima);


        // Konten
        $mail->isHTML(true); 
        $mail->Subject = $subjek;
        $mail->Body = nl2br($pesan); // Gunakan nl2br untuk format baris baru dari textarea
        $mail->AltBody = strip_tags($pesan);

        // Kirim Email
        $mail->send();
        
        echo "
        <script>
            alert('Email Berhasil Dikirim ke $penerima');
            document.location.href = 'email.php'; // Ganti ke halaman yang benar
        </script>
        ";

    } catch (Exception $e) {
        echo "
        <script>
            alert('Email Gagal Dikirim. Mailer Error: {$mail->ErrorInfo}');
            document.location.href = 'email.php'; // Ganti ke halaman yang benar
        </script>
        ";
    }
}
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item active">Kirim Email</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <div class="card card-">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-paper-plane"></i> Formulir Pengiriman Email</h3>
                        </div>
                        <form action="" method="post" id="emailForm">
                            <div class="card-body">
                                <!-- Email Penerima -->
                                <div class="form-group">
                                    <label for="email_penerima" class="font-weight-bold">
                                        <i class="fas fa-user text-info"></i> Email Penerima
                                    </label>
                                    <input type="email" class="form-control form-control-lg" id="email_penerima" name="email_penerima" placeholder="Masukkan email penerima..." required>
                                    <small class="form-text text-muted">Pastikan email valid dan dapat menerima email.</small>
                                </div>

                                <!-- Subject -->
                                <div class="form-group">
                                    <label for="subject" class="font-weight-bold">
                                        <i class="fas fa-heading text-info"></i> Subject
                                    </label>
                                    <input type="text" class="form-control form-control-lg" id="subject" name="subject" placeholder="Masukkan judul email..." required>
                                    <small class="form-text text-muted">Buat subject yang ringkas dan jelas.</small>
                                </div>
                                
                                <!-- Pesan -->
                                <div class="form-group">
                                    <label for="pesan" class="font-weight-bold">
                                        <i class="fas fa-comment text-info"></i> Pesan
                                    </label>
                                    <textarea class="form-control form-control-lg" name="pesan" id="pesan" rows="12" placeholder="Tulis pesan email di sini..." required style="resize: vertical;"></textarea>
                                    <small class="form-text text-muted">Gunakan format yang jelas dan profesional.</small>
                                </div>
                            </div>
                            <div class="card-footer">
                                <a href="index.php" class="btn btn-secondary btn-sm-custom">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </a>

                                <button type="submit" name="tambah" class="btn btn-primary btn-sm-custom" title="Kirim email">
                                    <i class="fas fa-paper-plane"></i> Kirim Email
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
    .form-control-lg {
        border-radius: 0.5rem;
        border: 1px solid #e3e6f0;
        transition: all 0.3s ease;
    }
    
    .form-control-lg:focus {
        border-color: #17a2b8;
        box-shadow: 0 0 0 0.2rem rgba(23, 162, 184, 0.25);
    }
    
    /* Tombol Kecil Custom */
    .btn-sm-custom {
        padding: 0.5rem 1.25rem;
        font-weight: 500;
        font-size: 0.95rem;
        border-radius: 0.4rem;
        transition: all 0.3s ease;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        border: none;
        color: white;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(23, 162, 184, 0.4);
    }
    
    .btn-secondary {
        background-color: #6c757d;
        border: none;
        color: white;
    }
    
    .btn-secondary:hover {
        background-color: #5a6268;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(108, 117, 125, 0.4);
    }
    
    .card {
        border: none;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border-radius: 0.75rem;
        overflow: hidden;
    }
    
    .card-header {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        border: none;
        padding: 1.5rem;
    }
    
    .card-header .card-title {
        color: white;
        font-weight: 600;
        margin: 0;
        font-size: 1.3rem;
    }
    
    .card-body {
        padding: 2rem;
        background-color: #f8f9fa;
    }
    
    .card-footer {
        background-color: white;
        border-top: 1px solid #e3e6f0;
        padding: 1.25rem 2rem;
        display: flex;
        gap: 0.75rem;
    }
    
    .form-group label {
        color: #2c3e50;
        margin-bottom: 0.75rem;
        font-size: 1rem;
    }
    
    .form-text {
        font-size: 0.85rem;
        margin-top: 0.5rem;
        color: #6c757d;
    }
    
    .text-info {
        color: #17a2b8 !important;
        margin-right: 0.5rem;
    }
    
    /* Responsive */
    @media (max-width: 576px) {
        .btn-sm-custom {
            padding: 0.45rem 1rem;
            font-size: 0.9rem;
        }
        
        .card-footer {
            flex-direction: column;
            padding: 1rem 1.5rem;
        }
        
        .card-footer .btn {
            width: 100%;
        }
    }
</style>

<script>
    // Validasi form sebelum submit
    document.getElementById('emailForm')?.addEventListener('submit', function(e) {
        const email = document.getElementById('email_penerima').value;
        const subject = document.getElementById('subject').value;
        const pesan = document.getElementById('pesan').value;
        
        // Validasi email format
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            e.preventDefault();
            alert('Format email tidak valid. Silakan periksa kembali.');
            return false;
        }
        
        // Validasi panjang subject
        if (subject.length < 3) {
            e.preventDefault();
            alert('Subject minimal 3 karakter.');
            return false;
        }
        
        // Validasi panjang pesan
        if (pesan.length < 10) {
            e.preventDefault();
            alert('Pesan minimal 10 karakter.');
            return false;
        }
        
        return true;
    });
</script>

<?php include 'layout/footer.php'; ?>