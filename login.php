<?php
session_start();

if(isset($_SESSION['pegawai_id']) || $_SESSION['pegawai_id'] != '') {
    header("Location: home-menu.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login</title>
    <link rel="stylesheet" href="/apps/assets/dist/assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="/apps/assets/dist/assets/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="/apps/assets/dist/assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="/apps/assets/dist/assets/vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="/apps/assets/dist/assets/css/style.css">
    <link rel="shortcut icon" href="/apps/assets/dist/assets/images/logo.png" />
  </head>
  <body>
    <div class="container-scroller">
      <div class="container-fluid page-body-wrapper full-page-wrapper">
        <div class="row w-100">
          <div class="content-wrapper full-page-wrapper d-flex align-items-center auth login-bg">
            <div class="card col-lg-4 mx-auto">
              <div class="card-body px-5 py-5">
                <h3 class="card-title text-start mb-3">Login</h3>
                <form action="cek_login.php" method="POST">
                  <div class="form-group">
                    <label>Username *</label>
                    <input type="text" name="username" class="form-control p_input">
                  </div>
                  <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password" class="form-control p_input">
                  </div>
                  <div class="form-group d-flex align-items-center justify-content-between">
                    <div class="form-check">
                      <label class="form-check-label">
                        <input type="checkbox" class="form-check-input"> Remember me </label>
                    </div>
                  </div>
                  <div class="text-center d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-block enter-btn">Login</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <script src="/apps/assets/dist/assets/vendors/js/vendor.bundle.base.js"></script>
    <script src="/apps/assets/dist/assets/js/off-canvas.js"></script>
    <script src="/apps/assets/dist/assets/js/misc.js"></script>
    <script src="/apps/assets/dist/assets/js/settings.js"></script>
    <script src="/apps/assets/dist/assets/js/todolist.js"></script>
  </body>
</html>