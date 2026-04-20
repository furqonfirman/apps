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
                    '/apps/index.php'
                );
            };
        </script>
    </body>
    </html>
    <?php
    exit();
}
?>