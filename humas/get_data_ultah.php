<?php
include("../laporan/nyambung.php");

$query = "SELECT 
            m.id, 
            p.PEGAWAI_ID as pegawai_id,
            CONCAT_WS(' ', p.GELAR_DPN, p.NAMA, p.GELAR_BLK) AS nama_pegawai,
            m.message,
            p.HP,
            m.created_at,
            m.status
          FROM rssh_new_app.wa_message m
          JOIN rssh_hcr.pegawai p ON m.pegawai_id = p.PEGAWAI_ID
          ORDER BY m.created_at DESC";

$result = mysqli_query($koneksi, $query);
$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode(['data' => $data]);