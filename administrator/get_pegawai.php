<?php
require('../laporan/nyambung.php');

$search = isset($_GET['q']) ? trim($_GET['q']) : '';

$sql = "
    SELECT PEGAWAI_ID, NAMA
    FROM rssh_hcr.pegawai
    WHERE aktif = 1
      AND NAMA IS NOT NULL
      AND TRIM(NAMA) <> ''
";

if ($search !== '') {
    $search = mysqli_real_escape_string($koneksi, $search);
    $sql .= " AND NAMA LIKE '%$search%'";
}

$sql .= " ORDER BY NAMA ASC LIMIT 20";

$result = mysqli_query($koneksi, $sql);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = [
        "id"   => $row['PEGAWAI_ID'],
        "text" => $row['NAMA']
    ];
}

echo json_encode([
    "results" => $data
]);
