<?php

include 'config/database.php';

if (isset($_GET['action']) && $_GET['action'] == "table_data") {

    header('Content-Type: application/json; charset=utf-8');

    $_POST = $_POST ?? [];

    $columns = [
        0 => 'id_mahasiswa',
        1 => 'nama',
        2 => 'prodi',
        3 => 'jk',
        4 => 'telepon',
        5 => 'id_mahasiswa'
    ];

    // Hitung total data
    $q = $db->query("SELECT COUNT(id_mahasiswa) AS jumlah FROM mahasiswa");
    $count = $q->fetch_assoc();
    $totalData = $count['jumlah'];
    $totalFiltered = $totalData;

    // Default parameter dari DataTables
    $limit = isset($_POST['length']) ? (int)$_POST['length'] : 10;
    $start = isset($_POST['start']) ? (int)$_POST['start'] : 0;
    $orderIndex = $_POST['order'][0]['column'] ?? 0;
    $order = $columns[$orderIndex] ?? 'id_mahasiswa';
    $dir = strtoupper($_POST['order'][0]['dir'] ?? 'DESC');
    $dir = ($dir === 'ASC' || $dir === 'DESC') ? $dir : 'DESC';

    // Jika tanpa pencarian
    if (empty($_POST['search']['value'])) {

        $query = $db->query("
            SELECT id_mahasiswa,nama,prodi,jk,telepon 
            FROM mahasiswa 
            ORDER BY $order $dir 
            LIMIT $limit OFFSET $start
        ");

    } else {

        $search = $db->real_escape_string($_POST['search']['value']);

        $query = $db->query("
            SELECT id_mahasiswa,nama,prodi,jk,telepon 
            FROM mahasiswa 
            WHERE nama LIKE '%$search%' 
               OR telepon LIKE '%$search%'
            ORDER BY $order $dir 
            LIMIT $limit OFFSET $start
        ");

        $qc = $db->query("
            SELECT COUNT(id_mahasiswa) AS jumlah 
            FROM mahasiswa 
            WHERE nama LIKE '%$search%' 
               OR telepon LIKE '%$search%'
        ");

        $fc = $qc->fetch_assoc();
        $totalFiltered = $fc['jumlah'];
    }

    $data = [];
    $no = $start + 1;

    while ($row = $query->fetch_assoc()) {

        $nested = [];
        $nested['no'] = $no++;
        $nested['nama'] = htmlspecialchars($row['nama']);
        $nested['prodi'] = htmlspecialchars($row['prodi']);
        $nested['jk'] = htmlspecialchars($row['jk']);
        $nested['telepon'] = htmlspecialchars($row['telepon']);

        $nested['aksi'] = '
            <div class="text-center">
                <a href="detail-mahasiswa.php?id_mahasiswa='.$row['id_mahasiswa'].'" class="btn btn-secondary btn-sm"><i class="fas fa-eye"></i> Detail</a>
                <a href="ubah-mahasiswa.php?id_mahasiswa='.$row['id_mahasiswa'].'" class="btn btn-success btn-sm"><i class="fas fa-edit"></i> Ubah</a>
                <a href="hapus-mahasiswa.php?id_mahasiswa='.$row['id_mahasiswa'].'" class="btn btn-danger btn-sm btn-delete" data-name="Mahasiswa: '.htmlspecialchars($row['nama'], ENT_QUOTES).'"><i class="fas fa-trash"></i> Hapus</a>
            </div>
        ';

        $data[] = $nested;
    }

    echo json_encode([
        "draw" => intval($_POST['draw'] ?? 1),
        "recordsTotal" => intval($totalData),
        "recordsFiltered" => intval($totalFiltered),
        "data" => $data
    ]);
}
?>
