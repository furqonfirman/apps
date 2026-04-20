<?php
session_start();

if (isset($_SESSION['pegawai_id']) && !empty($_SESSION['pegawai_id'])) {
    header("Location: home-menu.php");
    exit();
} else {
    header("Location: login.php");
    exit();
}
?>