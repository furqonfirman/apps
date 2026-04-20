<?php
require('../laporan/nyambung.php');

if (!isset($_GET['jenis'])) {
    echo json_encode([]);
    exit;
}

$jenis = (int)$_GET['jenis'];

$query = "SELECT id, nama FROM b_ms_unit 
          WHERE aktif=1 AND kategori = 2 AND parent_id = $jenis 
          ORDER BY nama";

$result = mysqli_query($koneksi, $query);

$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
?>
