<?php
$conn = mysqli_connect("localhost", "root", "", "borangpermohonan_bantuan");

if (!$conn) {
    die("Sambungan gagal: " . mysqli_connect_error());
}
?>