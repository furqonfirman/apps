<?php
$_SESSION['nama'];
$_SESSION['unitId'];
$_SESSION['LP'];
$lottiePath = '/apps/laporan/assets/img/Male.json';
if (isset($_SESSION['LP'])) {
    if ($_SESSION['LP'] === 'L') {
        $lottiePath = '/apps/laporan/assets/img/Male.json';
    } else if ($_SESSION['LP'] === 'P') {
        $lottiePath = '/apps/laporan/assets/img/Female.json';
    }
}
?>
<div class="sidebar">

    <div class="sidebar-title">
        <img src="/apps/laporan/assets/img/logo1.png" class="sidebar-logo">
        <span>ADMINISTRATOR</span>
    </div>

    <div class="user-section">

        <div class="user-container">
            <div id="lottie-user" class="user-lottie"></div>

            <div class="user-info">
                <div class="user-name">
                    <?= $_SESSION['nama']; ?>
                </div>

                <div class="user-unit">
                    <?= $_SESSION['user_id']; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- MENU -->
    <?php

    $pegawaiId = $_SESSION['pegawai_id'];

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
    ON ums.master_module_id = 2
    AND ums.aktif = 1
JOIN rssh_new_app.user_master_module um
    ON um.id = ums.master_module_id
    AND um.aktif = 1
LEFT JOIN rssh_new_app.user_role_permission urp
    ON urp.master_role_id = upr.master_role_id
    AND urp.sub_module_id = ums.id
LEFT JOIN rssh_new_app.user_master_permission ump
    ON ump.id = urp.permission_id

WHERE upr.pegawai_id = 320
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
    if (!$rsidebar) {
        die("Query Error: " . mysqli_error($koneksi));
    }

    // echo $query;

    $parents  = [];
    $children = [];
    $allowed_urls = [];

    while ($row = mysqli_fetch_assoc($rsidebar)) {
        if (!empty($row['url']) && $row['url'] !== '#') {
            if (!empty($row['permissions'])) {
                $allowed_urls[] = $row['url'];
            }
        }

        if (empty($row['parent_id'])) {
            $parents[$row['sub_module_id']] = $row;
        } else {
            $children[$row['parent_id']][] = $row;
        }
    }
    $_SESSION['allowed_pages'] = $allowed_urls;
    // echo "<script>";
    // echo "var menuData = " . json_encode($_SESSION['allowed_pages']) . ";";
    // echo "console.log('Data Menu (Pretty):', JSON.stringify(menuData, null, 2));";
    // echo "</script>";

    // Jika user tidak memiliki menu, tampilkan alert
    if (empty($parents)) {
        echo "
        <script>
            showSwal(
                'warning',
                'Oops!',
                'Sorry..!! Anda tidak memiliki hak akses ke aplikasi ini!!!',
                '/apps/home-menu.php'
            );
        </script>";
    }

    ?>

    <!-- HTML sidebar -->
    <?php foreach ($parents as $parentId => $parent): ?>

        <?php
        // Cek apakah parent punya child yang memiliki permission
        $hasChildWithPermission = false;
        if (!empty($children[$parentId])) {
            foreach ($children[$parentId] as $child) {
                if (!empty($child['permissions'])) {
                    $hasChildWithPermission = true;
                    break; // cukup 1 child yang punya permission
                }
            }
        }

        // Jika tidak ada child yang punya permission, skip parent
        if (!$hasChildWithPermission) {
            continue;
        }
        ?>

        <div class="sidebar-item">
            <div class="sidebar-link menu-toggle">
                <span><?= htmlspecialchars($parent['nama_sub_module']); ?></span>
                <span class="arrow-icon"><i class="fa-solid fa-angle-right"></i></span>
            </div>

            <?php if (!empty($children[$parentId])): ?>
                <!-- <ul class="submenu">
                    <?php foreach ($children[$parentId] as $child): ?>
                        <?php
                        // Tampilkan child hanya jika ada permission
                        if (empty($child['permissions'])) {
                            continue;
                        }
                        ?>
                        <li class="submenu-item select-report">
                            <a href="<?= htmlspecialchars($child['url']); ?>">
                                <?= htmlspecialchars($child['nama_sub_module']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul> -->
                <ul class="submenu">
                    <?php foreach ($children[$parentId] as $child): ?>
                        <?php if (empty($child['permissions'])) continue; ?>
                        <li class="submenu-item select-report">
                            <a href="<?= htmlspecialchars($child['url']); ?>">
                                <?= htmlspecialchars($child['nama_sub_module']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>

            <?php endif; ?>

        </div>
    <?php endforeach; ?>

    <div class="sidebar-item">
        <a href="/apps/home-menu.php" class="sidebar-portal">
            Portal
        </a>
    </div>
    <!-- LOGOUT -->
    <div class="sidebar-item">
        <a href="../laporan/logout.php" class="sidebar-logout">
            Logout
        </a>
    </div>

</div>