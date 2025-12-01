<?php
session_start();

if (!isset($_SESSION['login'])) {
    echo "Not logged in";
    exit;
}

include 'config/database.php';
include 'config/controller.php';

echo "<h2>Debug Mahasiswa Queries</h2>";

echo "<h3>1. Test koneksi database</h3>";
if ($db) {
    echo "✓ Database connected<br>";
} else {
    echo "✗ Database error: " . mysqli_connect_error() . "<br>";
    exit;
}

echo "<h3>2. Total Mahasiswa</h3>";
$total = select("SELECT COUNT(*) as cnt FROM mahasiswa");
echo "Total rows: " . ($total[0]['cnt'] ?? 0) . "<br>";

echo "<h3>3. Query GROUP BY Prodi</h3>";
$prodi_result = select("SELECT prodi, COUNT(*) as total FROM mahasiswa GROUP BY prodi");
echo "<pre>";
var_dump($prodi_result);
echo "</pre>";

echo "<h3>4. Query GROUP BY Gender</h3>";
$gender_result = select("SELECT jenis_kelamin, COUNT(*) as total FROM mahasiswa GROUP BY jenis_kelamin");
echo "<pre>";
var_dump($gender_result);
echo "</pre>";

echo "<h3>5. Sample Data Mahasiswa</h3>";
$sample = select("SELECT id_mahasiswa, nama, prodi, jenis_kelamin FROM mahasiswa LIMIT 5");
echo "<pre>";
var_dump($sample);
echo "</pre>";

echo "<h3><a href='mahasiswa.php'>Back to Mahasiswa</a></h3>";
?>
