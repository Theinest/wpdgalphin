<?php
$conn = mysqli_connect('localhost', 'root', '', 'wp_dg_alphin');
if ($conn) {
    echo "Koneksi berhasil!";
} else {
    echo "Gagal: " . mysqli_connect_error();
}
?>
