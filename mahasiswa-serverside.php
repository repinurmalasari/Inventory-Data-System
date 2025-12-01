<?php
include 'config/database.php';

if ($_GET['action'] == "table_data") {
    // return JSON
    header('Content-Type: application/json; charset=utf-8');
    // ensure POST indexes exist to avoid notices when DataTables sends via GET accidentally
    $_POST = $_POST ?? array();
    
    // list kolom
    $columns = array(
        0 => 'id_mahasiswa',
        1 => 'nama',
        2 => 'prodi',
        3 => 'jk',
        4 => 'telepon',
        5 => 'id_mahasiswa'
    );
    
    // menghitung jumlah data dari tabel mahasiswa
    $querycount = $db->query("SELECT count(id_mahasiswa) as jumlah FROM mahasiswa");
    $datacount = $querycount->fetch_array();
    
    $totalData = $datacount['jumlah'];
    
    $totalFiltered = $totalData;
    
    // safe defaults if missing
    $limit = isset($_POST['length']) ? (int) $_POST['length'] : 10;
    $start = isset($_POST['start']) ? (int) $_POST['start'] : 0;
    $orderColIndex = isset($_POST['order'][0]['column']) ? (int) $_POST['order'][0]['column'] : 0;
    $order = isset($columns[$orderColIndex]) ? $columns[$orderColIndex] : 'id_mahasiswa';
    $dir = isset($_POST['order'][0]['dir']) && in_array(strtoupper($_POST['order'][0]['dir']), ['ASC','DESC']) ? $_POST['order'][0]['dir'] : 'DESC';
    
    if (empty($_POST['search']['value'])) {
        // jika tidak ada pencarian data jalankan query
        $query = $db->query("SELECT id_mahasiswa,nama,prodi,jk,telepon FROM mahasiswa ORDER BY $order $dir LIMIT $limit OFFSET $start");
    } else {
        // jika ada pemcarian data jalankan query berikut
        $search = $db->real_escape_string($_POST['search']['value']);
        $query = $db->query("SELECT id_mahasiswa,nama,prodi,jk,telepon FROM mahasiswa WHERE nama LIKE '%$search%' OR telepon LIKE '%$search%' ORDER BY $order $dir LIMIT $limit OFFSET $start");
        
        $querycount = $db->query("SELECT count(id_mahasiswa) as jumlah FROM mahasiswa WHERE nama LIKE '%$search%' OR telepon LIKE '%$search%'");
        
        $datacount = $querycount->fetch_array();
        $totalFiltered = $datacount['jumlah'];
    }
    
    $data = array();
    if ($query && $query->num_rows > 0) {
        $no = $start + 1;
        while ($value = $query->fetch_assoc()) {
            $nestedData = [];
            $nestedData['no'] = $no;
            $nestedData['nama'] = htmlspecialchars($value['nama']);
            $nestedData['prodi'] = htmlspecialchars($value['prodi']);
            $nestedData['jk'] = htmlspecialchars($value['jk']);
            $nestedData['telepon'] = htmlspecialchars($value['telepon']);

            $nestedData['aksi'] = '<div class="text-center" width="20%">'
                . '<a href="detail-mahasiswa.php?id_mahasiswa='.$value['id_mahasiswa'].'" class="btn btn-secondary btn-sm"><i class="fas fa-eye"></i> Detail</a> '
                . '<a href="ubah-mahasiswa.php?id_mahasiswa='.$value['id_mahasiswa'].'" class="btn btn-success btn-sm"><i class="fas fa-edit"></i> Ubah</a> '
                . '<a href="hapus-mahasiswa.php?id_mahasiswa='.$value['id_mahasiswa'].'" class="btn btn-danger btn-sm btn-delete" data-name="Mahasiswa: '.htmlspecialchars($value['nama'], ENT_QUOTES).'"><i class="fas fa-trash"></i>Hapus</a>'
                . '</div>';

            $data[] = $nestedData;
            $no++;
        }
    }
    
    $json_data = [
        "draw"            => intval($_POST['draw']),
        "recordsTotal"    => intval($totalData),
        "recordsFiltered" => intval($totalFiltered),
        "data"            => $data
    ];
    
    echo json_encode($json_data);
}
?>