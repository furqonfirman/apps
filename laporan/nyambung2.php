<?php 
$koneksi = mysqli_connect("192.168.10.180","hifa","hifaxyz","rssh_billing");
// Check connection
if (mysqli_connect_errno()){
	echo "Koneksi database gagal : " . mysqli_connect_error();
}
mysqli_set_charset($koneksi, "utf8mb4");
?>

