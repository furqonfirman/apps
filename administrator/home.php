<?php
require('../laporan/nyambung.php');

$title = 'HOME';
require_once '../laporan/title.php';
include("cek_akses.php");
?>


<!DOCTYPE html>
<html lang="en">
<?php include(__DIR__ . "/template/head.php"); ?>

<body>

    <?php
    include(__DIR__ . "/template/sidebar.php");
    include(__DIR__ . "/template/navbar.php");
    ?>

    <!-- ===================== -->
    <!--     KONTEN KANAN      -->
    <!-- ===================== -->
    <div class="content-wrapper">
        <div id="dynamic-content">
            <div id="alert-wrapper" class="alert text-center mt-3" style="background:#40E0D0; color:#000; font-weight:bold;">
                welcome halaman administrator.
            </div>
        </div>
    </div>

    <?php
    include(__DIR__ . "/template/footer.php");
    include("sekerip.php");
    ?>
</body>

</html>