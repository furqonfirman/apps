<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['pegawai_id']) || empty($_SESSION['pegawai_id'])) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Session Expired</title>
        <?php include("alert.php"); ?>
    </head>
    <body style="background-color: #f4f6f9;">
        <script>
            window.onload = function() {
                showSwal(
                    'warning', 
                    'Sesi Berakhir', 
                    'Sesi Anda telah habis. Silakan login kembali.', 
                    '/apps/login.php'
                );
            };
        </script>
    </body>
    </html>
    <?php
    exit();
}

$current_page = basename($_SERVER['PHP_SELF']);
$system_files = ['index.php', 'dashboard.php'];

if (!in_array($current_page, $system_files)) {
    if (!isset($_SESSION['allowed_pages_laporan']) || !in_array($current_page, $_SESSION['allowed_pages_laporan'])) {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>Access Denied</title>
            <?php include("alert.php"); ?>
        </head>
        <body style="background-color: #f4f6f9;">
            <script>
                window.onload = function() {
                    showSwal(
                        'warning', 
                        'Oops!!!', 
                        'Sorry..!! Anda tidak memiliki hak akses ke aplikasi ini!!!', 
                        '/apps/home-menu.php'
                    );
                };
            </script>
            <div style="display:none;"> 
        <?php
        exit();
    }
}
?>