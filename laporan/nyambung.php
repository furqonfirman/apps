<?php 
$koneksi = mysqli_connect("111.16.211.168","toor","toor123","rssh_billing");
// Check connection
if (mysqli_connect_errno()){
	echo "Koneksi database gagal : " . mysqli_connect_error();
}
mysqli_set_charset($koneksi, "utf8mb4");
?>

