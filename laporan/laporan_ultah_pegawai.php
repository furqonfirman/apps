<?php
// 1. Error Reporting (Aktifkan untuk melihat error spesifik jika 500 muncul lagi)
error_reporting(E_ALL);
ini_set('display_errors', 1);

require('nyambung.php');
include("session.php");

// 2. Bersihkan Input & Logika Filter
$tgl_awal  = isset($_GET['tgl1']) ? $_GET['tgl1'] : date('Y-m-d');
$tgl_akhir = isset($_GET['tgl2']) ? $_GET['tgl2'] : date('Y-m-d', strtotime('+7 days'));

// Escape string untuk keamanan
$tgl1_db = mysqli_real_escape_string($koneksi, $tgl_awal);
$tgl2_db = mysqli_real_escape_string($koneksi, $tgl_akhir);

// 3. Query Template WA
$query_wa = "SELECT t.message FROM rssh_new_app.wa_template t
             JOIN rssh_new_app.wa_category c ON t.category_id = c.id
             WHERE c.category_name = 'birthday' AND t.is_active = 1 LIMIT 1";
$res_wa = mysqli_query($koneksi, $query_wa);
$template_pesan = ($res_wa && mysqli_num_rows($res_wa) > 0) ? mysqli_fetch_assoc($res_wa)['message'] : "Selamat Ulang Tahun!";

// 4. Query Utama (Menggunakan Nama Kolom Sesuai SQL Anda yang Lancar)
$query = "SELECT 
            p.PEGAWAI_ID, 
            p.NIP,
            TRIM(CONCAT(
                IF(p.GELAR_DPN IS NOT NULL AND p.GELAR_DPN <> '', CONCAT(p.GELAR_DPN, ' '), ''),
                p.NAMA,
                IF(p.GELAR_BLK IS NOT NULL AND p.GELAR_BLK <> '', CONCAT(', ', p.GELAR_BLK), '')
            )) AS NAMA_LENGKAP_GELAR,
            p.TGLAHIR,
            u.namaunit,
            DATE_FORMAT(p.TGLAHIR, '%d %M') as HARI_ULTAH,
            (YEAR(CURDATE()) - YEAR(p.TGLAHIR)) AS UMUR_SEKARANG
          FROM rssh_hcr.pegawai p
          LEFT JOIN rssh_hcr.ms_unit u ON p.idunit = u.idunit
          WHERE p.AKTIF = 1 
          AND DATE_FORMAT(p.TGLAHIR, '%m%d') BETWEEN DATE_FORMAT('$tgl1_db', '%m%d') AND DATE_FORMAT('$tgl2_db', '%m%d')
          ORDER BY DATE_FORMAT(p.TGLAHIR, '%m%d') ASC";

$result = mysqli_query($koneksi, $query);

// Cek jika query gagal total
if (!$result) {
    die("Database Error: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Ultah Pegawai</title>
    <?php include(__DIR__ . "/template/head.php"); ?>
    <style>
        body { background: #f8f9fa; padding: 20px; font-family: 'Segoe UI', sans-serif; }
        .filter-box { background: #fff; padding: 20px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border-left: 5px solid #40E0D0; }
        .table-container { background: #fff; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); overflow: hidden; margin-top: 20px; }
        .thead-custom { background: #40E0D0; color: #000; font-weight: bold; }
        .badge-ultah { background: #e0fcf9; color: #00b894; font-weight: bold; border: 1px solid #00b894; }
        .badge-age { background: #6c5ce7; color: white; width: 30px; height: 30px; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; }
        .is-today { background-color: #fff9db !important; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="text-center mb-4">
            <h2 class="font-weight-bold">🎂 DAFTAR ULANG TAHUN PEGAWAI</h2>
            <p class="text-muted small">Periode: <?= date('d M', strtotime($tgl_awal)) ?> s/d <?= date('d M', strtotime($tgl_akhir)) ?></p>
        </div>

        <div class="filter-box mx-auto" style="max-width: 900px;">
            <form method="GET" class="row align-items-end">
                <div class="col-md-4">
                    <label class="small font-weight-bold text-uppercase">Mulai</label>
                    <input type="date" name="tgl1" class="form-control" value="<?= $tgl_awal ?>">
                </div>
                <div class="col-md-4">
                    <label class="small font-weight-bold text-uppercase">Sampai</label>
                    <input type="date" name="tgl2" class="form-control" value="<?= $tgl_akhir ?>">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-info btn-block shadow-sm font-weight-bold">FILTER</button>
                </div>
            </form>
        </div>

        <div class="table-container mx-auto" style="max-width: 1100px;">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-custom text-center">
                        <tr>
                            <th>No</th>
                            <th>NIP</th>
                            <th class="text-left">Nama Pegawai</th>
                            <th>Unit Kerja</th>
                            <th>Tgl Lahir</th>
                            <th>Hari Ultah</th>
                            <th>Umur</th>
                        </tr>
                    </thead>
                    <!-- <tbody>
                        <?php
                        $no = 1;
                        $today_md = date('m-d');
                        while ($row = mysqli_fetch_assoc($result)):
                            $row_md = date('m-d', strtotime($row['TGLAHIR']));
                            $class_today = ($row_md == $today_md) ? 'is-today' : '';
                        ?>
                            <tr class="text-center <?= $class_today ?>">
                                <td><?= $no++ ?></td>
                                <td><small><?= $row['NIP'] ?></small></td>
                                <td class="text-left font-weight-bold">
                                    <?= $row['NAMA_LENGKAP_GELAR'] ?>
                                    <?= ($row_md == $today_md) ? ' 🌟' : '' ?>
                                </td>
                                <td><?= $row['namaunit'] ?? '-' ?></td>
                                <td><?= date('d-m-Y', strtotime($row['TGLAHIR'])) ?></td>
                                <td><span class="badge badge-ultah p-2"><?= $row['HARI_ULTAH'] ?></span></td>
                                <td><span class="badge-age"><?= $row['UMUR_SEKARANG'] ?></span></td>
                            </tr>
                        <?php endwhile; ?>
                        <?php if (mysqli_num_rows($result) == 0): ?>
                            <tr><td colspan="7" class="text-center py-5 text-muted">Tidak ada data.</td></tr>
                        <?php endif; ?>
                    </tbody> -->
                </table>
            </div>
        </div>

        <div class="text-center mt-4">
            <div class="alert alert-light border d-inline-block">
                <small class="d-block text-muted">Template Ucapan:</small>
                <!-- "<?= htmlspecialchars($template_pesan) ?>" -->
            </div>
        </div>
    </div>
</body>
</html>