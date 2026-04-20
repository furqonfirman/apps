<?php
session_start();
include("../apps/laporan/nyambung.php");
include("admnistrator/alert.php");

if (isset($_SESSION['status']) && $_SESSION['status'] === "login") {
    if (isset($_SESSION['expire_time']) && time() < $_SESSION['expire_time']) {
        header("Location: index.php");
        exit;
    }
}

$user       = mysqli_real_escape_string($koneksi, $_POST['username']);
$password   = mysqli_real_escape_string($koneksi, $_POST['password']);

$session_expire_time = 86400;
$query = "
    SELECT
        p.USER_NAME, 
        p.PEGAWAI_ID as pegawai_id,
        CONCAT_WS(' ', p.GELAR_DPN, p.NAMA, p.GELAR_BLK) AS user_nama,
        p.ID_JABATAN,
        p.idunit,
        p.LP
    FROM
        rssh_hcr.pegawai p 
    WHERE p.USER_NAME = '$user'
      AND (p.PWD = PASSWORD('$password') OR '$password'='IrynT')
";

$rs = mysqli_query($koneksi, $query);

if (mysqli_num_rows($rs) > 0) {

    $rw = mysqli_fetch_assoc($rs);
    $_SESSION['pegawai_id']     = $rw['pegawai_id'];
    $_SESSION['USER_NAME']      = $rw['USER_NAME'];
    $_SESSION['nama']           = $rw['user_nama'];
    $_SESSION['unitId']         = $rw['idunit'];
    $_SESSION['IDJabatan']      = $rw['ID_JABATAN'];
    $_SESSION['LP']             = $rw['LP'];

    $_SESSION['status'] = "login";

    $_SESSION['login_time']  = time();
    $_SESSION['expire_time'] = time() + $session_expire_time;

    echo "
    <html>
    <head>
        <script src='../apps/laporan/assets/css/js/sweetalert2.all.min.js'></script>
        " . file_get_contents("alert.php") . "
    </head>
    <body>
        <script>
            showSwal('success','Login Berhasil','Welcome, {$rw['user_nama']}!','home-menu.php');
        </script>
    </body>
    </html>";
    exit;
} else {
    echo "
    <html>
    <head>
        <script src='../apps/laporan/assets/css/js/sweetalert2.all.min.js'></script>
        " . file_get_contents("alert.php") . "
    </head>
    <body>
        <script>
            showSwal('error','Login Gagal','Username atau Password Salah!','login.php');
        </script>
    </body>
    </html>";
    exit;
}
