<!-- ===================== -->
<!--       SIDEBAR         -->
<!-- ===================== -->
<div class="sidebar">

    <div class="sidebar-title">
        <img src="/apps/laporan/assets/img/logo1.png" class="sidebar-logo">
        <span> Dashboard Laporan</span>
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

    $query = "SELECT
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
            ) AS jumlah_permission_child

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

        WHERE upr.pegawai_id = $pegawaiId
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
            jumlah_permission_child > 0

        ORDER BY
            ums.urutan ASC;";

    $result = mysqli_query($koneksi, $query);
    if (!$result) {
        die("Query Error: " . mysqli_error($koneksi));
    }

    // echo $query;

    $parents  = [];
    $children = [];
    $allowed_urls_laporan = [];

    while ($row = mysqli_fetch_assoc($result)) {
        if (!empty($row['url']) && $row['url'] !== '#') {
            if (!empty($row['permissions'])) {
                $allowed_urls_laporan[] = basename($row['url']);
            }
        }

        if (empty($row['parent_id'])) {
            $parents[$row['sub_module_id']] = $row;
        } else {
            $children[$row['parent_id']][] = $row;
        }
    }
    $_SESSION['allowed_pages_laporan'] = array_unique($allowed_urls_laporan);
    // echo "<script>";
    // echo "var menuData = " . json_encode($_SESSION['allowed_pages_laporan']) . ";";
    // echo "console.log('Data Menu (Pretty):', JSON.stringify(menuData, null, 2));";
    // echo "</script>";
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
        <div class="sidebar-item">

            <div class="sidebar-link menu-toggle">
                <span><?= htmlspecialchars($parent['nama_sub_module']); ?></span>
                <span class="arrow-icon">❯</span>
            </div>

            <?php if (!empty($children[$parentId])): ?>
                <ul class="submenu">
                    <?php foreach ($children[$parentId] as $child): ?>
                        <li class="submenu-item select-report"
                            data-target="<?= htmlspecialchars($child['url']); ?>">
                            <?= htmlspecialchars($child['nama_sub_module']); ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

        </div>
    <?php endforeach; ?>
    <!-- <div class="sidebar-item">
        <a href="../administrator/index.php" class="sidebar-admin">
            MODUL ADMNISTARTOR
        </a>
    </div> -->
    <div class="sidebar-item">
        <a href="/apps/home-menu.php" class="sidebar-admin">
            Portal
        </a>
    </div>
    <!-- LOGOUT -->
    <div class="sidebar-item">
        <a href="logout.php" class="sidebar-logout">
            Logout
        </a>
    </div>

</div>