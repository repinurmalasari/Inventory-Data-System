<?php

//fungsi menampilkan (read) 
function select($query)
{
    global $db;

    $result = mysqli_query($db, $query);
    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

//fungsi menambahkan (create)
function create_barang($post)
{
    global $db;
    // sanitize inputs
    $nama = mysqli_real_escape_string($db, $post['nama'] ?? '');
    $jumlah = (int) ($post['jumlah'] ?? 0);
    $harga = (float) ($post['harga'] ?? 0);

    // generate a simple barcode value (adjust as needed)
    $barcode = 'BRG' . time();

    // insert using explicit columns to avoid issues if table columns change
    $query = "INSERT INTO barang (nama, jumlah, harga, barcode, tanggal) VALUES ('{$nama}', {$jumlah}, {$harga}, '{$barcode}', NOW())";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// fungsi menambahkan mahasiswa
function upload_foto_field($fileInputName = 'foto')
{
    if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] !== UPLOAD_ERR_OK) {
        return '';
    }

    $file = $_FILES[$fileInputName];
    $tmp = $file['tmp_name'];
    $name = $file['name'];
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','gif'];

    if (!in_array($ext, $allowed, true)) {
        return false; // signal invalid extension
    }

    $targetDir = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR;
    if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);

    $filename = uniqid('foto_') . '.' . $ext;
    $target = $targetDir . $filename;

    if (move_uploaded_file($tmp, $target)) {
        return $filename;
    }
    return '';
}

// fungsi menambahkan mahasiswa
function create_mahasiswa($post)
{
    global $db;

    $nama = mysqli_real_escape_string($db, $post['nama'] ?? '');
    $prodi = mysqli_real_escape_string($db, $post['prodi'] ?? '');
    $jk = mysqli_real_escape_string($db, $post['jk'] ?? '');
    $telepon = mysqli_real_escape_string($db, $post['telepon'] ?? '');
    $email = mysqli_real_escape_string($db, $post['email'] ?? '');
    // allow HTML from CKEditor in alamat, escape only for SQL
    $alamat = mysqli_real_escape_string($db, $post['alamat'] ?? '');

    // handle upload
    $fotoResult = upload_foto_field('foto');
    if ($fotoResult === false) {
        // invalid file extension
        return -1;
    }
    $foto = $fotoResult ?: '';

    // insert with explicit columns (adjust if your table differs)
    $query = "INSERT INTO mahasiswa (nama, prodi, jk, telepon, email, foto, alamat) VALUES ('{$nama}', '{$prodi}', '{$jk}', '{$telepon}', '{$email}', '{$foto}', '{$alamat}')";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// fungsi mengubah mahasiswa
function update_mahasiswa($post)
{
    global $db;

    $id = (int) ($post['id_mahasiswa'] ?? 0);
    if ($id <= 0) return 0;

    $nama = mysqli_real_escape_string($db, $post['nama'] ?? '');
    $prodi = mysqli_real_escape_string($db, $post['prodi'] ?? '');
    $jk = mysqli_real_escape_string($db, $post['jk'] ?? '');
    $telepon = mysqli_real_escape_string($db, $post['telepon'] ?? '');
    $email = mysqli_real_escape_string($db, $post['email'] ?? '');
    $alamat = mysqli_real_escape_string($db, $post['alamat'] ?? '');
    $fotoLama = mysqli_real_escape_string($db, $post['fotoLama'] ?? '');

    // check upload
    $fotoResult = upload_foto_field('foto');
    if ($fotoResult === false) {
        return -1; // invalid file
    }
    $foto = $fotoResult ?: $fotoLama;

    $query = "UPDATE mahasiswa SET nama = '{$nama}', prodi = '{$prodi}', jk = '{$jk}', telepon = '{$telepon}', email = '{$email}', foto = '{$foto}', alamat = '{$alamat}' WHERE id_mahasiswa = {$id}";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// query ubah data
function update_barang($post, $id_barang)
{
    global $db;

    $nama = $post['nama'];
    $jumlah = $post['jumlah'];
    $harga = $post['harga'];

    $query = "UPDATE barang SET nama = '$nama', jumlah = '$jumlah', harga = '$harga' WHERE id_barang = $id_barang";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// fungsi menghapus data barang
function delete_barang($id_barang)
{
    global $db;

    // query hapus data barang
    $query = "DELETE FROM barang WHERE id_barang = $id_barang";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// fungsi menambahkan akun
function create_akun($post)
{
    global $db;

    $nama = mysqli_real_escape_string($db, $post['nama'] ?? '');
    $username = mysqli_real_escape_string($db, $post['username'] ?? '');
    $email = mysqli_real_escape_string($db, $post['email'] ?? '');
    $level = (int) ($post['level'] ?? 3);
    $password = $post['password'] ?? '';

    if (trim($username) === '' || trim($password) === '') return 0;

    // hash password
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO akun (nama, username, email, password, level) VALUES ('{$nama}', '{$username}', '{$email}', '{$hash}', {$level})";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// fungsi mengubah akun
function update_akun($post)
{
    global $db;

    $id = (int) ($post['id_akun'] ?? 0);
    if ($id <= 0) return 0;

    $nama = mysqli_real_escape_string($db, $post['nama'] ?? '');
    $username = mysqli_real_escape_string($db, $post['username'] ?? '');
    $email = mysqli_real_escape_string($db, $post['email'] ?? '');
    $level = (int) ($post['level'] ?? 3);
    $password = $post['password'] ?? '';

    // if password provided, hash and update it; otherwise keep existing
    if (trim($password) !== '') {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $query = "UPDATE akun SET nama = '{$nama}', username = '{$username}', email = '{$email}', password = '{$hash}', level = {$level} WHERE id_akun = {$id}";
    } else {
        $query = "UPDATE akun SET nama = '{$nama}', username = '{$username}', email = '{$email}', level = {$level} WHERE id_akun = {$id}";
    }

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// fungsi menghapus mahasiswa
function delete_mahasiswa($id_mahasiswa)
{
    global $db;

    $id = (int) $id_mahasiswa;
    if ($id <= 0) return 0;

    $query = "DELETE FROM mahasiswa WHERE id_mahasiswa = {$id}";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// fungsi menghapus akun
function delete_akun($id_akun)
{
    global $db;

    $id = (int) $id_akun;
    if ($id <= 0) return 0;

    $query = "DELETE FROM akun WHERE id_akun = {$id}";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

