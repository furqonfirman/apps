<!DOCTYPE html>
<html lang="en">
<?php
require_once '../session.php';
include('template/head.php');
require('../laporan/nyambung.php');

$title = 'HOME';
?>
<style>
    .main-panel {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .content-wrapper {
        flex-grow: 1;
    }

    #containerFilter {
        transition: all 0.3s ease-in-out;
    }
</style>

<body>
    <div class="container-scroller">
        <!-- ===========
                    SIDEBAR
                =========== -->
        <?php
        include('template/sidebar.php');
        ?>
        <!-- ===========
                    END SIDEBAR
                =========== -->
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- ===========
                    NAVBAR
                =========== -->
            <?php
            include('template/navbar.php');
            ?>
            <!-- ===========
                    END NAVBAR
                =========== -->
            <div class="main-panel">
                <!-- ===========
                    KONTEN
                =========== -->
                <div class="content-wrapper">
                    <div class="alert text-center mt-0" style="background:#40E0D0; color:#000; font-weight:bold;">
                        Silahkan pilih laporan dan filter...!!!
                    </div>

                    <div class="row">
                    </div>
                </div>
                <!-- ===========
                   END KONTEN
                =========== -->
                <!-- ===========
                    FOOTER
                =========== -->
                <?php
                include('template/footer.php');
                ?>
                <!-- END FOOTER -->
            </div>
        </div>
    </div>
    <?php
    include('template/sekerip.php');
    ?>
</body>

</html>