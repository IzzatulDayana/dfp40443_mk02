<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "borangpermohonan_bantuan");
if (!$conn) {
    die("Sambungan gagal: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama          = trim($_POST['nama'] ?? '');
    $no_matrik     = trim($_POST['no_matrik'] ?? '');
    $jabatan       = $_POST['jabatan'] ?? '';
    $jenis_bantuan = $_POST['jenis_bantuan'] ?? '';

    $err = [];

    if (empty($nama))          $err['nama'] = "Nama penuh wajib diisi.";
    if (empty($no_matrik))     $err['no_matrik'] = "No. pendaftaran wajib diisi.";
    if (empty($jabatan))       $err['jabatan'] = "Sila pilih jabatan anda.";
    if (empty($jenis_bantuan)) $err['jenis_bantuan'] = "Sila pilih jenis bantuan.";

    if (!empty($err)) {
        $_SESSION['err'] = $err;
        $_SESSION['old'] = $_POST;
        header("Location: index.php");
        exit();
    }

    // 1. SESSION
    $_SESSION['bantuan'] = [
        'nama'          => $nama,
        'no_matrik'     => $no_matrik,
        'jabatan'       => $jabatan,
        'jenis_bantuan' => $jenis_bantuan
    ];

    // 2. COOKIES (60 saat)
    $tempoh = time() + 60;
    setcookie("c_nama", $nama, $tempoh, "/");
    setcookie("c_matrik", $no_matrik, $tempoh, "/");
    setcookie("c_bantuan", $jenis_bantuan, $tempoh, "/");

    // 3. MYSQL
    $kosong_pendapatan = 0.00;
    $kosong_sebab = "-";
    $stmt = $conn->prepare("INSERT INTO permohonan_bantuan (nama, no_matrik, jabatan, jenis_bantuan, pendapatan_keluarga, sebab_mohon) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssds", $nama, $no_matrik, $jabatan, $jenis_bantuan, $kosong_pendapatan, $kosong_sebab);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php?status=berjaya");
    exit();
}
?>