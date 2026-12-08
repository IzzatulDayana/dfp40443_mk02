<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "db_permohonan");
if (!$conn) {
    die("Sambungan gagal: " . mysqli_connect_error());
}

$sumber = isset($_GET['sumber']) ? $_GET['sumber'] : 'mysql';

$nama = "";
$nokp = "";
$notel = "";
$emel = "";
$alamat = "";
$pendapatan = "";

if (isset($_SESSION['old_input'])) {
    $nama = $_SESSION['old_input']['nama'] ?? '';
    $nokp = $_SESSION['old_input']['nokp'] ?? '';
    $notel = $_SESSION['old_input']['notel'] ?? '';
    $emel = $_SESSION['old_input']['emel'] ?? '';
    $alamat = $_SESSION['old_input']['alamat'] ?? '';
    $pendapatan = $_SESSION['old_input']['pendapatan'] ?? '';
    unset($_SESSION['old_input']);
} else {
    if ($sumber === 'session') {
        $nama = $_SESSION['data_bantuan']['nama'] ?? '';
        $nokp = $_SESSION['data_bantuan']['nokp'] ?? '';
        $notel = $_SESSION['data_bantuan']['notel'] ?? '';
        $emel = $_SESSION['data_bantuan']['emel'] ?? '';
        $alamat = $_SESSION['data_bantuan']['alamat'] ?? '';
        $pendapatan = $_SESSION['data_bantuan']['pendapatan'] ?? '';
    } elseif ($sumber === 'cookies') {
        $nama = $_COOKIE['cookie_nama'] ?? '';
        $nokp = $_COOKIE['cookie_nokp'] ?? '';
        $notel = $_COOKIE['cookie_notel'] ?? '';
        $emel = $_COOKIE['cookie_emel'] ?? '';
        $alamat = $_COOKIE['cookie_alamat'] ?? '';
        $pendapatan = $_COOKIE['cookie_pendapatan'] ?? '';
    } elseif ($sumber === 'mysql') {
        $query = mysqli_query($conn, "SELECT * FROM permohonan_bantuan WHERE id = 1");
        if ($row = mysqli_fetch_assoc($query)) {
            $nama = $row['nama'];
            $nokp = $row['nokp'];
            $notel = $row['notel'];
            $emel = $row['emel'];
            $alamat = $row['alamat'];
            $pendapatan = $row['pendapatan'];
        }
    }
}

$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);

require 'borang.view.php';