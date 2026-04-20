<?php
require_once '../session.php';
require('../laporan/nyambung2.php');
require('../laporan/meta.php');
date_default_timezone_set('Asia/Jakarta');
$filter     = $_GET['filter'];
$tglsingle  = $_GET['tanggalsingle'];
$tgl1       = $_GET['tanggal1'];
$tgl2       = $_GET['tanggal2'];
$bulan      = $_GET['bulan'];
$penjamin   = $_GET['penjamin'];
$JnsLayanan = $_GET['JnsLayanan'];
$TmpLayanan = $_GET['TmpLayanan'];
$statusSelect = $_GET['statusSelect'];
$title = 'LAPORAN DIAGNOSA PASIEN';
require_once '../laporan/title.php';

/* ================================
   KONDISI FILTER TANGGAL
================================ */
if ($filter == 'harian') {
    $tgl1 = $tglsingle;
    $tgl2 = $tglsingle;
    $whereTanggal = "DATE(p.tgl) = '$tgl1'";
    $hasilTanggal = "Harian: $tglsingle";
} elseif ($filter == 'bulanan') {
    list($th, $bl) = explode("-", $bulan);
    $tgl1 = "$th-$bl-01";
    $tgl2 = date("Y-m-t", strtotime($tgl1));
    $whereTanggal = "MONTH(p.tgl)='$bl' AND YEAR(p.tgl)='$th'";
    $hasilTanggal = "Bulanan: $bulan";
} else {
    $whereTanggal = "DATE(p.tgl) BETWEEN '$tgl1' AND '$tgl2'";
    $hasilTanggal = "Rentang: $tgl1 s/d $tgl2";
}

/* ================================
   FILTER PENJAMIN
================================ */
if ($penjamin > 0) {
    $fpenjamin = " AND bk.kso_id = $penjamin ";
} else {
    $fpenjamin = "";
}

/* ================================
   FILTER JENIS / TEMPAT LAYANAN
================================ */
$fUnit = "";
if ($TmpLayanan > 0) {
    $fUnit = " AND p.unit_id = $TmpLayanan ";
} elseif ($JnsLayanan > 0) {
    $fUnit = " AND p.jenis_layanan = $JnsLayanan ";
}

if ($statusSelect == 0) {
    $fstatusSelect = " AND bk.isbaru = 0 ";
} elseif ($statusSelect == 1) {
    $fstatusSelect = " AND bk.isbaru = 1 ";
} else {
    $fstatusSelect = "";
}

$query = "
SELECT 
    d.nama,
    d.kode,
    k.nama as nama_penjamin,

    -- 0 thn: 0 bln 1 hr
    SUM(CASE WHEN bk.umur_thn=0 AND bk.umur_bln=0 AND bk.umur_hr=1 AND mp.sex='L' THEN 1 END) AS AL,
    SUM(CASE WHEN bk.umur_thn=0 AND bk.umur_bln=0 AND bk.umur_hr=1 AND mp.sex='P' THEN 1 END) AS AP,

    -- 0–31 hr
    SUM(CASE WHEN bk.umur_thn=0 AND bk.umur_bln=0 AND bk.umur_hr BETWEEN 2 AND 31 AND mp.sex='L' THEN 1 END) AS BL,
    SUM(CASE WHEN bk.umur_thn=0 AND bk.umur_bln=0 AND bk.umur_hr BETWEEN 2 AND 31 AND mp.sex='P' THEN 1 END) AS BP,

    -- 1–2 bln
    SUM(CASE WHEN bk.umur_thn=0 AND bk.umur_bln BETWEEN 1 AND 2 AND mp.sex='L' THEN 1 END) AS CL,
    SUM(CASE WHEN bk.umur_thn=0 AND bk.umur_bln BETWEEN 1 AND 2 AND mp.sex='P' THEN 1 END) AS CP,

    -- 3–5 bln
    SUM(CASE WHEN bk.umur_thn=0 AND bk.umur_bln BETWEEN 3 AND 5 AND mp.sex='L' THEN 1 END) AS DL,
    SUM(CASE WHEN bk.umur_thn=0 AND bk.umur_bln BETWEEN 3 AND 5 AND mp.sex='P' THEN 1 END) AS DP,

    -- 6–11 bln
    SUM(CASE WHEN bk.umur_thn=0 AND bk.umur_bln BETWEEN 6 AND 11 AND mp.sex='L' THEN 1 END) AS EL,
    SUM(CASE WHEN bk.umur_thn=0 AND bk.umur_bln BETWEEN 6 AND 11 AND mp.sex='P' THEN 1 END) AS EP,

    -- range tahun
    SUM(CASE WHEN bk.umur_thn BETWEEN 1 AND 4  AND mp.sex='L' THEN 1 END) AS FL,
    SUM(CASE WHEN bk.umur_thn BETWEEN 1 AND 4  AND mp.sex='P' THEN 1 END) AS FP,

    SUM(CASE WHEN bk.umur_thn BETWEEN 5 AND 9  AND mp.sex='L' THEN 1 END) AS GL,
    SUM(CASE WHEN bk.umur_thn BETWEEN 5 AND 9  AND mp.sex='P' THEN 1 END) AS GP,

    SUM(CASE WHEN bk.umur_thn BETWEEN 10 AND 14 AND mp.sex='L' THEN 1 END) AS HL,
    SUM(CASE WHEN bk.umur_thn BETWEEN 10 AND 14 AND mp.sex='P' THEN 1 END) AS HP,

    SUM(CASE WHEN bk.umur_thn BETWEEN 15 AND 19 AND mp.sex='L' THEN 1 END) AS IL,
    SUM(CASE WHEN bk.umur_thn BETWEEN 15 AND 19 AND mp.sex='P' THEN 1 END) AS IP,

    SUM(CASE WHEN bk.umur_thn BETWEEN 20 AND 24 AND mp.sex='L' THEN 1 END) AS JL,
    SUM(CASE WHEN bk.umur_thn BETWEEN 20 AND 24 AND mp.sex='P' THEN 1 END) AS JP,

    SUM(CASE WHEN bk.umur_thn BETWEEN 25 AND 29 AND mp.sex='L' THEN 1 END) AS KL,
    SUM(CASE WHEN bk.umur_thn BETWEEN 25 AND 29 AND mp.sex='P' THEN 1 END) AS KP,

    SUM(CASE WHEN bk.umur_thn BETWEEN 30 AND 34 AND mp.sex='L' THEN 1 END) AS LL,
    SUM(CASE WHEN bk.umur_thn BETWEEN 30 AND 34 AND mp.sex='P' THEN 1 END) AS LP,

    SUM(CASE WHEN bk.umur_thn BETWEEN 35 AND 39 AND mp.sex='L' THEN 1 END) AS LL1,
    SUM(CASE WHEN bk.umur_thn BETWEEN 35 AND 39 AND mp.sex='P' THEN 1 END) AS LP1,

    SUM(CASE WHEN bk.umur_thn BETWEEN 40 AND 44 AND mp.sex='L' THEN 1 END) AS ML,
    SUM(CASE WHEN bk.umur_thn BETWEEN 40 AND 44 AND mp.sex='P' THEN 1 END) AS MP,

    SUM(CASE WHEN bk.umur_thn BETWEEN 45 AND 49 AND mp.sex='L' THEN 1 END) AS NL,
    SUM(CASE WHEN bk.umur_thn BETWEEN 45 AND 49 AND mp.sex='P' THEN 1 END) AS NP,

    SUM(CASE WHEN bk.umur_thn BETWEEN 50 AND 54 AND mp.sex='L' THEN 1 END) AS OL,
    SUM(CASE WHEN bk.umur_thn BETWEEN 50 AND 54 AND mp.sex='P' THEN 1 END) AS OP,

    SUM(CASE WHEN bk.umur_thn BETWEEN 55 AND 59 AND mp.sex='L' THEN 1 END) AS PL,
    SUM(CASE WHEN bk.umur_thn BETWEEN 55 AND 59 AND mp.sex='P' THEN 1 END) AS PP,

    SUM(CASE WHEN bk.umur_thn BETWEEN 60 AND 64 AND mp.sex='L' THEN 1 END) AS QL,
    SUM(CASE WHEN bk.umur_thn BETWEEN 60 AND 64 AND mp.sex='P' THEN 1 END) AS QP,

    SUM(CASE WHEN bk.umur_thn BETWEEN 65 AND 69 AND mp.sex='L' THEN 1 END) AS RL,
    SUM(CASE WHEN bk.umur_thn BETWEEN 65 AND 69 AND mp.sex='P' THEN 1 END) AS RP,

    SUM(CASE WHEN bk.umur_thn BETWEEN 70 AND 74 AND mp.sex='L' THEN 1 END) AS SL,
    SUM(CASE WHEN bk.umur_thn BETWEEN 70 AND 74 AND mp.sex='P' THEN 1 END) AS SP,

    SUM(CASE WHEN bk.umur_thn BETWEEN 75 AND 79 AND mp.sex='L' THEN 1 END) AS TL,
    SUM(CASE WHEN bk.umur_thn BETWEEN 75 AND 79 AND mp.sex='P' THEN 1 END) AS TP,

    SUM(CASE WHEN bk.umur_thn BETWEEN 80 AND 84 AND mp.sex='L' THEN 1 END) AS UL,
    SUM(CASE WHEN bk.umur_thn BETWEEN 80 AND 84 AND mp.sex='P' THEN 1 END) AS UP,

    SUM(CASE WHEN bk.umur_thn >= 85 AND mp.sex='L' THEN 1 END) AS VL,
    SUM(CASE WHEN bk.umur_thn >= 85 AND mp.sex='P' THEN 1 END) AS VP,

    -- gender total
    SUM(CASE WHEN mp.sex='P' THEN 1 END) AS jml_p,
    SUM(CASE WHEN mp.sex='L' THEN 1 END) AS jml_l,

    -- baru lama
    SUM(CASE WHEN bk.isbaru='1' THEN 1 END) AS baru,
    SUM(CASE WHEN bk.isbaru='0' THEN 1 END) AS lama,

    COUNT(*) AS jml

FROM b_pelayanan p
JOIN b_kunjungan bk ON p.kunjungan_id = bk.id
JOIN b_diagnosa dg ON dg.kunjungan_id = bk.id
JOIN b_ms_diagnosa d ON d.id = dg.ms_diagnosa_id
JOIN b_ms_pasien mp ON mp.id = bk.pasien_id
JOIN b_ms_kso k ON k.id = bk.kso_id

WHERE 
    $whereTanggal
    $fpenjamin
    $fUnit
    $fstatusSelect
    AND dg.primer = 1

GROUP BY dg.ms_diagnosa_id
ORDER BY jml DESC;
";

// echo "<pre>";
// echo $query;
// echo "</pre>";
$start_time = microtime(true);
$rsDiag = mysqli_query($koneksi, $query);
$end_time = microtime(true);
$execution_time = $end_time - $start_time;
//echo "<p><strong>load time:</strong> " . round($execution_time, 4) . " detik</p>";
$data = [];
while ($row = mysqli_fetch_assoc($rsDiag)) {
    $data[] = $row;
}

$kolomUsia = [
    'AP',
    'AL',
    'BP',
    'BL',
    'CP',
    'CL',
    'DP',
    'DL',
    'EP',
    'EL',
    'FP',
    'FL',
    'GP',
    'GL',
    'HP',
    'HL',
    'IP',
    'IL',
    'JP',
    'JL',
    'KP',
    'KL',
    'LP',
    'LL',
    'LP1',
    'LL1',
    'MP',
    'ML',
    'NP',
    'NL',
    'OP',
    'OL',
    'PP',
    'PL',
    'QP',
    'QL',
    'RP',
    'RL',
    'SP',
    'SL',
    'TP',
    'TL',
    'UP',
    'UL',
    'VP',
    'VL'
];
$totalKolomUsia = count($kolomUsia) * 2;
/* ================================
   TAMPILKAN FILTER DI MODAL
================================ */
?>

<!-- <div class="container mt-3">
    <h4>Preview Filter Laporan</h4>
    <div class="p-3 border bg-light">
        <p><strong>Filter:</strong> <?= ucfirst($filter) ?></p>
        <?php if ($filter == 'harian'): ?>
            <p><strong>Tanggal:</strong> <?= $tglsingle ?></p>
        <?php elseif ($filter == 'bulanan'): ?>
            <p><strong>Bulan:</strong> <?= $bulan ?></p>
        <?php else: ?>
            <p><strong>Rentang Tanggal:</strong> <?= $tgl1 ?> s/d <?= $tgl2 ?></p>
        <?php endif; ?>
        <p><strong>Penjamin:</strong> <?= $penjamin ?></p>
        <p><strong>Jenis Layanan:</strong> <?= $JnsLayanan ?></p>
        <p><strong>Tempat Layanan:</strong> <?= $TmpLayanan ?></p>
        <p><strong>Status:</strong> <?= $statusSelect ?></p>
    </div>
</div> -->


<style>
    .outer-scroll {
        width: 100%;
        overflow-x: auto;
        background-color: #f8f9fa;
        padding: 20px 0;
    }

    #tabelDiagnosis th,
    #tabelDiagnosis td {
        border: 1px solid #000 !important;
    }

    #tabelDiagnosis thead th {
        border-bottom: 1px solid #000 !important;
        border-top: 1px solid #000 !important;
    }

    #tabelDiagnosis thead tr:nth-child(2) th {
        border-bottom: 1px solid #000 !important;
    }

    #tabelDiagnosis thead tr:nth-child(3) th {
        border-bottom: 1px solid #000 !important;
    }

    @media print {

        @page {
            margin: 0.5cm;
            size: legal landscape;
        }

        body {
            margin: 0 !important;
            padding: 0 !important;
        }

        .no-print {
            display: none !important;
        }
        .btn,
        .text-center.mt-3.mb-5 {
            display: none !important;
        }

        #tabelDiagnosis {
            width: 100% !important;
            margin-top: 0 !important;
        }

        .table-secondary {
            background-color: #e2e3e5 !important;
            -webkit-print-color-adjust: exact;
        }
    }
</style>

<!-- KOP SURAT -->
<div class="mb-4" style="border-bottom:3px solid #000; padding-bottom:15px;">
    <div style="
        display:flex;
        align-items:center;
        justify-content:center;
        gap:20px;
        text-align:center;
    ">
        <!-- LOGO -->
        <div>
            <img src="../laporan/assets/img/logo1.png" alt="Logo" style="width:110px;">
        </div>

        <!-- TEKS KOP -->
        <div>
            <h4 class="m-0"><strong>RUMAH SAKIT ISLAM SITI HAJAR SIDOARJO</strong></h4>
            <p class="m-0" style="font-size:14px;">Green and Smart Hospital</p>
            <p class="m-0" style="font-size:13px;">
                Jl. Raden Patah No.70 - 72, Jasem, Bulusidokare, Kec. Sidoarjo, Kabupaten Sidoarjo, Jawa Timur
            </p>
            <p class="m-0" style="font-size:14px;">Telepon 031-8921233</p>
        </div>
    </div>
</div>

<!-- NAMA LAPORAN -->
<div class="text-center mb-4">
    <h5><strong>LAPORAN DIAGNOSA PASIEN</strong></h5>
    <?php
    if ($penjamin == 0) {
        $namaPenjamin = 'Semua';
    } else {
        $namaPenjamin = (!empty($data) && isset($data[0]['nama_penjamin'])) ? $data[0]['nama_penjamin'] : '-';
    }
    ?>
    <p>Periode: <?= $tgl1 ?> s/d <?= $tgl2 ?> &nbsp; | &nbsp; Penjamin: <?= $namaPenjamin ?></p>
</div>


<!-- TABLE -->
<div>
    <table id="tabelDiagnosis" class="table table-bordered table-striped table-hover display nowrap" style="font-size:13px;">

        <thead>
            <tr class="table-secondary text-center">
                <th rowspan="3" style="width: 3px;">No</th>
                <th rowspan="3" style="width: 10px;">ICD X</th>
                <th rowspan="3" style="width: 100px;">Diagnosis</th>
                <th colspan="46" style="width: 200px;">Usia</th>
            </tr>

            <tr class="table-secondary text-center">
                <th colspan="2" style="width: 7px;">0-1 hr</th>
                <th colspan="2">2-31 hr</th>
                <th colspan="2">1-2 bl</th>
                <th colspan="2">3-5 bl</th>
                <th colspan="2">6-11 bl</th>
                <th colspan="2">1-4 th</th>
                <th colspan="2">5-9 th</th>
                <th colspan="2">10-14 th</th>
                <th colspan="2">15-19 th</th>
                <th colspan="2">20-24 th</th>
                <th colspan="2">25-29 th</th>
                <th colspan="2">30-34 th</th>
                <th colspan="2">35-39 th</th>
                <th colspan="2">40-44 th</th>
                <th colspan="2">45-49 th</th>
                <th colspan="2">50-54 th</th>
                <th colspan="2">55-59 th</th>
                <th colspan="2">60-64 th</th>
                <th colspan="2">65-69 th</th>
                <th colspan="2">70-74 th</th>
                <th colspan="2">75-79 th</th>
                <th colspan="2">80-84 th</th>
                <th colspan="2">85 th</th>
            </tr>
            <tr class="table-secondary text-center">
                <th style="width: 7px;">P</th>
                <th class="align-middle">L</th>
                <th class="align-middle">P</th>
                <th class="align-middle">L</th>
                <th class="align-middle">P</th>
                <th class="align-middle">L</th>
                <th class="align-middle">P</th>
                <th class="align-middle">L</th>
                <th class="align-middle">P</th>
                <th class="align-middle">L</th>
                <th class="align-middle">P</th>
                <th class="align-middle">L</th>
                <th class="align-middle">P</th>
                <th class="align-middle">L</th>
                <th class="align-middle">P</th>
                <th class="align-middle">L</th>
                <th class="align-middle">P</th>
                <th class="align-middle">L</th>
                <th class="align-middle">P</th>
                <th class="align-middle">L</th>
                <th class="align-middle">P</th>
                <th class="align-middle">L</th>
                <th class="align-middle">P</th>
                <th class="align-middle">L</th>
                <th class="align-middle">P</th>
                <th class="align-middle">L</th>
                <th class="align-middle">P</th>
                <th class="align-middle">L</th>
                <th class="align-middle">P</th>
                <th class="align-middle">L</th>
                <th class="align-middle">P</th>
                <th class="align-middle">L</th>
                <th class="align-middle">P</th>
                <th class="align-middle">L</th>
                <th class="align-middle">P</th>
                <th class="align-middle">L</th>
                <th class="align-middle">P</th>
                <th class="align-middle">L</th>
                <th class="align-middle">P</th>
                <th class="align-middle">L</th>
                <th class="align-middle">P</th>
                <th class="align-middle">L</th>
                <th class="align-middle">P</th>
                <th class="align-middle">L</th>
                <th class="align-middle">P</th>
                <th class="align-middle">L</th>
            </tr>

            <tr class="table-secondary text-center">
            </tr>
        </thead>

        <tbody>
            <?php
            $no = 1;
            $jmlTotal = array_fill_keys($kolomUsia, 0);

            if (!empty($data)) {
                foreach ($data as $row) {
                    echo "<tr>";
                    echo "<td class='text-center'>{$no}</td>";
                    echo "<td class='text-center'>{$row['kode']}</td>";
                    echo "<td>{$row['nama']}</td>";

                    foreach ($kolomUsia as $k) {
                        $val = isset($row[$k]) ? $row[$k] : 0;
                        echo "<td class='text-center'>{$val}</td>";
                        $jmlTotal[$k] += $val;
                    }

                    echo "</tr>";
                    $no++;
                }
            } else {
                echo "<tr>";
                echo "<td colspan='49' class='text-center' style='padding: 20px; font-weight: bold; color: red;'>
                --- TIDAK ADA DATA ---
              </td>";
                echo "</tr>";
            }
            ?>
        </tbody>

        <tfoot>
            <tr class="text-center table-success fw-bold">
                <td></td>
                <td colspan="2" class="text-end">Total</td>
                <?php
                foreach ($kolomUsia as $k) {
                    echo "<td class='text-center'>{$jmlTotal[$k]}</td>";
                }
                ?>
            </tr>
        </tfoot>


    </table>
</div>
<div style="width: 100%; margin-top: 20px;">
    <div style="display: flex; justify-content: flex-end;">
        <div style="text-align: center; min-width: 250px; font-size: 13px;">
            <p>Sidoarjo, <?= date('d-m-Y') ?></p>
            
            <div style="margin-top: 60px;">
                <p style="margin-bottom: 0;"><strong>( <?= $_SESSION['nama']?> )</strong></p>
                <p style="margin-top: 0; font-size: 11px;">Petugas</p>
            </div>
        </div>
    </div>
</div>

<div class="text-center mt-3 mb-5 no-print">
    <button onclick="window.print()" class="btn btn-primary">
        <i class="bi bi-printer"></i> Print Laporan
    </button>
</div>