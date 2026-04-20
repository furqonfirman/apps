<!DOCTYPE html>
<html lang="en">
<?php
require_once 'session.php';
include('rekam-medis/template/head.php');
require('laporan/nyambung.php');
$userName  = $_SESSION['USER_NAME'];

$title = 'HOME';
$lottiePath = '/apps/laporan/assets/img/Female.json';
if (isset($_SESSION['LP'])) {
  if ($_SESSION['LP'] === 'L') {
    $lottiePath = '/apps/laporan/assets/img/Male.json';
  } else if ($_SESSION['LP'] === 'P') {
    $lottiePath = '/apps/laporan/assets/img/Female.json';
  }
}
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
    <nav class="sidebar sidebar-offcanvas" id="sidebar">
      <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top">
        <a class="sidebar-brand brand-logo" href="/apps/home-menu.php"><img src="/apps/assets/dist/assets/images/logo.svg" alt="logo" /></a>
        <a class="sidebar-brand brand-logo-mini" href="/apps/home-menu.php"><img src="/apps/assets/dist/assets/images/logo-mini.svg" alt="logo" /></a>
      </div>

      <ul class="nav">
        <li class="nav-item profile">
          <div class="profile-desc">
            <div class="profile-pic">
              <!-- <div class="count-indicator">
                        <img class="img-xs rounded-circle" src="/apps/assets/dist/assets/images/faces-clipart/pic-8.png" alt="">
                        <span class="count bg-success"></span>
                    </div> -->

              <div class="count-indicator">
                <div id="lottie-user" class="img-xs rounded-circle"></div>
                <span class="count bg-success"></span>
              </div>
              <div class="profile-name">
                <h5 class="mb-0 font-weight-normal"><?= htmlspecialchars($userName); ?></h5>
              </div>
            </div>
          </div>
        </li>

        <li class="nav-item nav-category">
          <span class="nav-link">Aksi</span>
        </li>
        <li class="nav-item menu-items">
          <a class="nav-link" href="../laporan/logout.php">
            <span class="menu-icon"><i class="mdi mdi-logout text-danger"></i></span>
            <span class="menu-title">Logout</span>
          </a>
        </li>
      </ul>
    </nav>
    <!-- ===========
                    END SIDEBAR
                =========== -->
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- ===========
                    NAVBAR
                =========== -->
      <?php
      include('rekam-medis/template/navbar.php');
      ?>
      <!-- ===========
                    END NAVBAR
                =========== -->
      <div class="main-panel">
        <!-- ===========
                    KONTEN
                =========== -->
        <div class="content-wrapper">
          <div class="page-header">
            <h3 class="page-title text-success font-weight-bold">
              <span class="page-title-icon bg-success text-white mr-2">
                <i class="mdi mdi-view-grid"></i>
              </span> MODUL
            </h3>
            <hr style="border-top: 3px solid #2e7d32; width: 50px; margin-left: 0;">
          </div>

          <div class="row">
            <?php
            require('laporan/nyambung.php');
            $pegawaiId = $_SESSION['pegawai_id'];

            // Query asli Anda yang sudah jalan normal
            $qhomemenu = "SELECT DISTINCT
                            ur.pegawai_id,
                            um.nama_module
                        FROM rssh_new_app.user_role ur
                        JOIN rssh_new_app.user_role_access ura 
                            ON ur.master_role_id = ura.master_role_id
                        JOIN rssh_new_app.user_module_sub ums 
                            ON ura.module_sub_id = ums.id
                        JOIN rssh_new_app.user_master_module um 
                            ON ums.master_module_id = um.id
                        WHERE ur.pegawai_id = $pegawaiId 
                        AND ums.aktif = 1 
                        AND um.aktif = 1;";

            $resulthomemenu = mysqli_query($koneksi, $qhomemenu);

            if (mysqli_num_rows($resulthomemenu) > 0) {
              while ($row = mysqli_fetch_assoc($resulthomemenu)) {

                $folder_name = strtolower(str_replace(' ', '_', $row['nama_module']));
                $target_url = $folder_name . "/index.php";

                // Menentukan icon dan warna secara manual agar tetap gaya Corona
                $icon_class = 'mdi mdi-cube-outline';
                $bg_class = 'text-success';
            ?>
                <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
                  <a href="<?php echo $target_url; ?>" style="text-decoration: none; width: 100%;">
                    <div class="card card-hover-effect" style="background-color: #191c24; border: 1px solid #2c2e33; transition: 0.3s;">
                      <div class="card-body">
                        <div class="row">
                          <div class="col-9">
                            <div class="d-flex align-items-center align-self-start">
                              <h4 class="mb-0 text-white" style="font-size: 14px; letter-spacing: 0.5px;">
                                <?php echo strtoupper($row['nama_module']); ?>
                              </h4>
                            </div>
                          </div>
                          <div class="col-3">
                            <div class="icon icon-box-success" style="width: 35px; height: 35px; background: rgba(0, 210, 91, 0.1); display: flex; align-items: center; justify-content: center; border-radius: 6px;">
                              <span class="<?php echo $icon_class; ?> <?php echo $bg_class; ?>" style="font-size: 20px;"></span>
                            </div>
                          </div>
                        </div>
                        <h6 class="text-muted font-weight-normal mt-3" style="font-size: 11px;">Buka Aplikasi <i class="mdi mdi-arrow-right-bold"></i></h6>
                      </div>
                    </div>
                  </a>
                </div>
            <?php
              }
            } else {
              echo "<div class='col-12'><p class='alert alert-dark text-danger border-danger'>Tidak ada akses</p></div>";
            }
            ?>
          </div>
        </div>

        <style>
          .card-hover-effect:hover {
            transform: translateY(-5px);
            border-color: #00d25b !important;
            box-shadow: 0 5px 15px rgba(0, 210, 91, 0.1);
          }
        </style>
        <!-- ===========
                   END KONTEN
                =========== -->
        <!-- ===========
                    FOOTER
                =========== -->
        <?php
        include('rekam-medis/template/footer.php');
        ?>
        <!-- END FOOTER -->
      </div>
    </div>
  </div>
  <?php
  include('rekam-medis/template/sekerip.php');
  ?>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.10.2/lottie.min.js"></script>

  <script>
    var userLottie = lottie.loadAnimation({
      container: document.getElementById('lottie-user'),
      renderer: 'svg',
      loop: true,
      autoplay: true,
      path: '<?= $lottiePath; ?>'
    });

    var animation = lottie.loadAnimation({
      container: document.getElementById('lottie-container'),
      renderer: 'svg',
      loop: true,
      autoplay: true,
      path: '/apps/laporan/assets/img/meditation.json'
    });
  </script>
</body>

</html>