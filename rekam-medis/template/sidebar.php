<?php
include("../session.php");
require_once('../laporan/nyambung.php');

$pegawaiId = $_SESSION['pegawai_id'];
$userName  = $_SESSION['USER_NAME'];

$qsidebar = "SELECT
    um.id AS module_id,
    um.nama_module,
    ums.id AS sub_module_id,
    ums.parent_id,
    ums.nama_sub_module,
    ums.url,
    ums.keterangan,
    ums.urutan AS sub_module_urutan,
    GROUP_CONCAT(
        DISTINCT ump.kode_permission
        ORDER BY ump.kode_permission ASC
        SEPARATOR ','
    ) AS permissions,
    (SELECT COUNT(*) 
     FROM rssh_new_app.user_role_permission urp_c
     JOIN rssh_new_app.user_module_sub ums_c ON ums_c.id = urp_c.sub_module_id
     WHERE urp_c.master_role_id = umr.id
     AND ums_c.parent_id = ums.id
    ) AS jumlah_permission_anak

FROM rssh_new_app.user_role upr
JOIN rssh_new_app.user_master_role umr
    ON umr.id = upr.master_role_id
    AND umr.aktif = 1
JOIN rssh_new_app.user_module_sub ums
    ON ums.master_module_id = 1
    AND ums.aktif = 1
JOIN rssh_new_app.user_master_module um
    ON um.id = ums.master_module_id
    AND um.aktif = 1
LEFT JOIN rssh_new_app.user_role_permission urp
    ON urp.master_role_id = upr.master_role_id
    AND urp.sub_module_id = ums.id
LEFT JOIN rssh_new_app.user_master_permission ump
    ON ump.id = urp.permission_id

WHERE upr.pegawai_id = '$pegawaiId'
AND (
    EXISTS (
        SELECT 1 FROM rssh_new_app.user_role_access ura
        WHERE ura.master_role_id = upr.master_role_id
        AND ura.module_sub_id = ums.id
    )
    OR EXISTS (
        SELECT 1 FROM rssh_new_app.user_role_access ura2
        JOIN rssh_new_app.user_module_sub child ON child.id = ura2.module_sub_id
        WHERE ura2.master_role_id = upr.master_role_id
        AND child.parent_id = ums.id
    )
)

GROUP BY
    um.id, um.nama_module,
    ums.id, ums.parent_id, ums.nama_sub_module,
    ums.url, ums.keterangan, ums.urutan

HAVING 
    permissions IS NOT NULL 
    OR 
    jumlah_permission_anak > 0

ORDER BY
    ums.urutan ASC;";

$rsidebar = mysqli_query($koneksi, $qsidebar);
$parents  = [];
$children = [];

while ($row = mysqli_fetch_assoc($rsidebar)) {
    if (empty($row['parent_id'])) {
        $parents[$row['sub_module_id']] = $row;
    } else {
        $children[$row['parent_id']][] = $row;
    }
}
?>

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
            <span class="nav-link">Main Menu</span>
        </li>

        <?php foreach ($parents as $parentId => $parent):
            $hasValidChild = false;
            if (isset($children[$parentId])) {
                foreach ($children[$parentId] as $c) {
                    if (!empty($c['permissions'])) {
                        $hasValidChild = true;
                        break;
                    }
                }
            }
            if (!$hasValidChild) continue;

            $targetId = "menu-id-" . $parentId;
        ?>
            <li class="nav-item menu-items">
                <a class="nav-link" data-bs-toggle="collapse" href="#<?= $targetId; ?>" aria-expanded="false" aria-controls="<?= $targetId; ?>">
                    <span class="menu-icon">
                        <i class="mdi mdi-layers"></i> </span>
                    <span class="menu-title"><?= htmlspecialchars($parent['nama_sub_module']); ?></span>
                    <i class="menu-arrow"></i>
                </a>

                <div class="collapse" id="<?= $targetId; ?>">
                    <ul class="nav flex-column sub-menu">
                        <?php foreach ($children[$parentId] as $child):
                            if (empty($child['permissions'])) continue;
                        ?>
                            <li class="nav-item">
                                <a class="nav-link submenu-item"
                                    href="javascript:void(0);"
                                    data-target="<?= htmlspecialchars($child['url']); ?>">
                                    <?= htmlspecialchars($child['nama_sub_module']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </li>
        <?php endforeach; ?>

        <li class="nav-item nav-category">
            <span class="nav-link">Aksi</span>
        </li>
        <li class="nav-item menu-items">
            <a class="nav-link" href="/apps/home-menu.php">
                <span class="menu-icon"><i class="mdi mdi-home"></i></span>
                <span class="menu-title">Portal</span>
            </a>
        </li>
        <li class="nav-item menu-items">
            <a class="nav-link" href="../laporan/logout.php">
                <span class="menu-icon"><i class="mdi mdi-logout text-danger"></i></span>
                <span class="menu-title">Logout</span>
            </a>
        </li>
    </ul>
</nav>