<?php 

session_start();

include 'config/app.php';

//check apakah tombol login ditekan
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $password = mysqli_real_escape_string($db, $_POST['password']);

    //secret key
    $secret_key = '6Le5ahYsAAAAABI1Eu92mk76_0I-VIE-xcvV-n2Q';

    $verifikasi = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$secret_key.'&response='.$_POST['g-recaptcha-response']);

    $response = json_decode($verifikasi);

if ($response->success != true) {
        $erorRecaptcha = true;

    } else {

    // check username
    $result = mysqli_query($db, "SELECT * FROM akun WHERE username = '$username' ");

    // jika ada usernya
    if (mysqli_num_rows($result) == 1) {
        //check password
        $hasil = mysqli_fetch_assoc($result);

        if (password_verify($password, $hasil['password'])) {
            //set session
            $_SESSION['login']      = true;
            $_SESSION['id_akun']    = $hasil['id_akun'];
            $_SESSION['nama']       = $hasil['nama'];
            $_SESSION['username']   = $hasil['username'];
            $_SESSION['email']      = $hasil['email'];
            $_SESSION['level']      = $hasil['level'];

            //jika login benar arahkan ke file index.php
            header("Location: index.php");
            exit;

        } else {
          $error = true;      //jika username/password salah
        }

        } else {
          $error = true;      //jika password salah
    }
  }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AdminLTE 3 | Log in</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome CDN - Pastikan ikon muncul -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="assets-template/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="assets-template/dist/css/adminlte.min.css">
  
  <style>
    /* Pastikan ikon terlihat jelas */
    .input-group-text {
      background-color: #e9ecef;
      border: 1px solid #ced4da;
    }
    .input-group-text .fas {
      color: #495057;
      font-size: 16px;
    }
  </style>

</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <div class="text-center">
      <img src="assets-template/dist/img/logo6.png" style="height: 80px; vertical-align: middle; margin-right: 10px;">
      <a href="#" style="display: inline-block; vertical-align: middle; text-decoration: none;">
        <b>Inventory</b>Data System
      </a>
    </div>
  </div>
  <!-- /.login-logo -->
  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg">Masukan username dan password</p>

      <?php if (isset($error)) : ?>
      <div class="alert alert-danger text-center">
        <b>Username/Password SALAH</b>
      </div>
      <?php endif; ?>

      <?php if (isset($erorRecaptcha)) : ?>
      <div class="alert alert-danger text-center">
        <b>Recaptcha Tidak Valid</b>
      </div>
      <?php endif; ?>

      <form action="" method="post">
        <div class="input-group mb-3">
          <input type="text" class="form-control" name="username" placeholder="Username..." required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>

        <div class="input-group mb-3">
          <input type="password" class="form-control" name="password" placeholder="Password..." required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>

        <div class="mb-3">
          <div class="g-recaptcha" data-sitekey="6Le5ahYsAAAAAN9unwNPGTpVdB4PLpHH-DgJSeso"></div>
        </div>

        <div class="row">
          <div class="col-8">
          </div>
          <!-- /.col -->
          <div class="col-4">
            <button type="submit" name="login" class="btn btn-primary btn-block">Masuk</button>
          </div>
          <!-- /.col -->
        </div>
      </form>

      <hr>
      <p class="mb-1 text-center">
        <span class="mt-5 mb-3 text-muted">Developer &copy;
          <a href="https://mubatekno.com">Repi Nurmalasari
          </a> <?= date('Y') ?>
        </span>
      </p>

    </div>
    <!-- /.login-card-body -->
  </div>
</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="assets-template/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="assets-template/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="assets-template/dist/js/adminlte.min.js"></script>
<script src="https://www.google.com/recaptcha/api.js"></script>

</body>
</html>