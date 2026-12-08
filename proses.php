<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "db_permohonan");
if (!$conn) {
    die("Sambungan gagal: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama'] ?? '');
    $nokp = trim($_POST['nokp'] ?? '');
    $notel = trim($_POST['notel'] ?? '');
    $emel = trim($_POST['emel'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $pendapatan = trim($_POST['pendapatan'] ?? '');

    $errors = [];

    if (empty($nama)) {
        $errors['nama'] = "Sila isi nama penuh";
    }

    if (empty($nokp)) {
        $errors['nokp'] = "Sila isi nombor kad pengenalan";
    } elseif (!ctype_digit($nokp)) {
        $errors['nokp'] = "Nombor kad pengenalan mestilah angka semata-mata";
    } elseif (strlen($nokp) !== 12) {
        $errors['nokp'] = "Nombor kad pengenalan mestilah 12 digit";
    }

    if (empty($notel)) {
        $errors['notel'] = "Sila isi nombor telefon";
    } elseif (!ctype_digit($notel)) {
        $errors['notel'] = "Nombor telefon mestilah angka semata-mata";
    } elseif (strlen($notel) < 10 || strlen($notel) > 12) {
        $errors['notel'] = "Nombor telefon mestilah antara 10 hingga 12 digit";
    }

    if (empty($emel) || !filter_var($emel, FILTER_VALIDATE_EMAIL)) {
        $errors['emel'] = "E-mel anda tidak lengkap";
    }

    if (empty($alamat)) {
        $errors['alamat'] = "Sila isi alamat rumah anda";
    }

    if ($pendapatan === '') {
        $errors['pendapatan'] = "Sila isi pendapatan isi rumah";
    } elseif (!is_numeric($pendapatan) || $pendapatan < 0) {
        $errors['pendapatan'] = "Pendapatan isi rumah mestilah dalam bentuk angka yang sah";
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old_input'] = [
            'nama' => $nama,
            'nokp' => $nokp,
            'notel' => $notel,
            'emel' => $emel,
            'alamat' => $alamat,
            'pendapatan' => $pendapatan
        ];
        header("Location: index.php");
        exit();
    }

    $_SESSION['data_bantuan'] = [
        'nama' => $nama,
        'nokp' => $nokp,
        'notel' => $notel,
        'emel' => $emel,
        'alamat' => $alamat,
        'pendapatan' => $pendapatan
    ];

    $masa_tamat = time() + 120;
    setcookie("cookie_nama", $nama, $masa_tamat, "/");
    setcookie("cookie_nokp", $nokp, $masa_tamat, "/");
    setcookie("cookie_notel", $notel, $masa_tamat, "/");
    setcookie("cookie_emel", $emel, $masa_tamat, "/");
    setcookie("cookie_alamat", $alamat, $masa_tamat, "/");
    setcookie("cookie_pendapatan", $pendapatan, $masa_tamat, "/");

    $nama_db = mysqli_real_escape_string($conn, $nama);
    $nokp_db = mysqli_real_escape_string($conn, $nokp);
    $notel_db = mysqli_real_escape_string($conn, $notel);
    $emel_db = mysqli_real_escape_string($conn, $emel);
    $alamat_db = mysqli_real_escape_string($conn, $alamat);
    $pendapatan_db = floatval($pendapatan);

    $semak = mysqli_query($conn, "SELECT id FROM permohonan_bantuan WHERE id = 1");
    if (mysqli_num_rows($semak) > 0) {
        mysqli_query($conn, "UPDATE permohonan_bantuan SET nama='$nama_db', nokp='$nokp_db', notel='$notel_db', emel='$emel_db', alamat='$alamat_db', pendapatan='$pendapatan_db' WHERE id = 1");
    } else {
        mysqli_query($conn, "INSERT INTO permohonan_bantuan (id, nama, nokp, notel, emel, alamat, pendapatan) VALUES (1, '$nama_db', '$nokp_db', '$notel_db', '$emel_db', '$alamat_db', '$pendapatan_db')");
    }

    header("Location: index.php?sumber=mysql");
    exit();
} else {
    header("Location: index.php");
    exit();
}