<?php 
session_start(); 
$conn = mysqli_connect("localhost", "root", "", "borangpermohonan_bantuan");
$papar = $_GET['papar'] ?? ''; // Semak menu mana yang ditekan
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Bantuan Pelajar</title>
    <!-- Pautan Bootstrap 5 yang lengkap -->
    <link href="https://jsdelivr.net" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .form-container { max-width: 650px; margin: 40px auto; }
        .card { border: 1px solid #d1d5db; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08); }
        .card-header-blue { background-color: #9e0df2; color: white; padding: 16px; text-align: center; }
        .form-control, .form-select { border: 1px solid #ced4da; border-radius: 4px; padding: 10px; }
        .btn-submit-blue { background-color: #9b3ce9; border: none; color: white; padding: 10px; font-weight: 500; border-radius: 4px; }
        .btn-submit-blue:hover { background-color: #0b76d1; color: white; }
    </style>
</head>
<body>

<div class="container form-container">
    <!-- Menu Navigasi [ Session ] [ Cookies ] [ MySQL ] dalam fail yang sama -->
    <div class="d-flex justify-content-end gap-2 mb-2">
        <a href="index.php?papar=session" class="btn btn-outline-primary btn-sm">[ Session ]</a>
        <a href="index.php?papar=cookies" class="btn btn-outline-secondary btn-sm">[ Cookies ]</a>
        <a href="index.php?papar=mysql" class="btn btn-outline-success btn-sm">[ MySQL ]</a>
    </div>

    <div class="card">
        <div class="card-header-blue">
            <h4 class="mb-0 fw-normal">Borang Permohonan Bantuan Pelajar</h4>
        </div>

        <div class="card-body p-4 bg-white">
            <?php if (isset($_GET['status']) && $_GET['status'] == 'berjaya'): ?>
                <div class="alert alert-success">Permohonan berjaya dihantar! Sila tekan menu Session, Cookies atau MySQL di atas untuk lihat output.</div>
            <?php endif; ?>

            <!-- JIKA TEKAN SESSION -->
            <?php if ($papar == 'session'): ?>
                <h5 class="mb-3 text-primary">Output Session (Hilang selepas tutup browser)</h5>
                <?php if (isset($_SESSION['bantuan'])): ?>
                    <ul class="list-group mb-3">
                        <li class="list-group-item"><strong>Nama:</strong> <?= htmlspecialchars($_SESSION['bantuan']['nama']) ?></li>
                        <li class="list-group-item"><strong>No. Pendaftaran:</strong> <?= htmlspecialchars($_SESSION['bantuan']['no_matrik']) ?></li>
                        <li class="list-group-item"><strong>Jabatan:</strong> <?= htmlspecialchars($_SESSION['bantuan']['jabatan']) ?></li>
                        <li class="list-group-item"><strong>Jenis Bantuan:</strong> <?= htmlspecialchars($_SESSION['bantuan']['jenis_bantuan']) ?></li>
                    </ul>
                <?php else: ?>
                    <div class="alert alert-warning">Tiada data dalam Session.</div>
                <?php endif; ?>
                <a href="index.php" class="btn btn-secondary btn-sm">Kembali ke Borang</a>

            <!-- JIKA TEKAN COOKIES -->
            <?php elseif ($papar == 'cookies'): ?>
                <h5 class="mb-3 text-secondary">Output Cookies (Hilang selepas 60 saat)</h5>
                <?php if (isset($_COOKIE['c_nama'])): ?>
                    <ul class="list-group mb-3">
                        <li class="list-group-item"><strong>Nama:</strong> <?= htmlspecialchars($_COOKIE['c_nama']) ?></li>
                        <li class="list-group-item"><strong>No. Pendaftaran:</strong> <?= htmlspecialchars($_COOKIE['c_matrik']) ?></li>
                        <li class="list-group-item"><strong>Jenis Bantuan:</strong> <?= htmlspecialchars($_COOKIE['c_bantuan']) ?></li>
                    </ul>
                <?php else: ?>
                    <div class="alert alert-warning">Cookies telah tamat tempoh atau tiada data.</div>
                <?php endif; ?>
                <a href="index.php" class="btn btn-secondary btn-sm">Kembali ke Borang</a>

            <!-- JIKA TEKAN MYSQL -->
            <?php elseif ($papar == 'mysql'): ?>
                <h5 class="mb-3 text-success">Output MySQL (Data Kekal)</h5>
                <?php $result = mysqli_query($conn, "SELECT * FROM permohonan_bantuan ORDER BY id DESC"); ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Nama</th>
                                <th>No. Matrik</th>
                                <th>Jabatan</th>
                                <th>Bantuan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><?= htmlspecialchars($row['no_matrik']) ?></td>
                                <td><?= htmlspecialchars($row['jabatan']) ?></td>
                                <td><?= htmlspecialchars($row['jenis_bantuan']) ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <a href="index.php" class="btn btn-secondary btn-sm">Kembali ke Borang</a>

            <!-- PAPARAN LALAI (BORANG PERMOHONAN) -->
            <?php else: ?>
                <form action="proses.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label text-secondary">Nama Penuh <span class="text-danger">(*Required)</span></label>
                        <input type="text" name="nama" class="form-control" value="<?= $_SESSION['old']['nama'] ?? '' ?>">
                        <?php if (isset($_SESSION['err']['nama'])): ?>
                            <small class="text-danger"><?= $_SESSION['err']['nama'] ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary">No. Pendaftaran <span class="text-danger">(*Required)</span></label>
                        <input type="text" name="no_matrik" class="form-control" value="<?= $_SESSION['old']['no_matrik'] ?? '' ?>">
                        <?php if (isset($_SESSION['err']['no_matrik'])): ?>
                            <small class="text-danger"><?= $_SESSION['err']['no_matrik'] ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary">Jabatan <span class="text-danger">(*Required)</span></label>
                        <select name="jabatan" class="form-select">
                            <option value="">Pilih Jabatan</option>
                            <option value="JTMK" <?= (($_SESSION['old']['jabatan'] ?? '') == 'JTMK') ? 'selected' : '' ?>>JTMK</option>
                            <option value="JKE" <?= (($_SESSION['old']['jabatan'] ?? '') == 'JKE') ? 'selected' : '' ?>>JKE</option>
                            <option value="JKM" <?= (($_SESSION['old']['jabatan'] ?? '') == 'JKM') ? 'selected' : '' ?>>JKM</option>
                            <option value="JP" <?= (($_SESSION['old']['jabatan'] ?? '') == 'JP') ? 'selected' : '' ?>>JP</option>
                            <option value="JPH" <?= (($_SESSION['old']['jabatan'] ?? '') == 'JPH') ? 'selected' : '' ?>>JPH</option>
                            <option value="JRKV" <?= (($_SESSION['old']['jabatan'] ?? '') == 'JRKV') ? 'selected' : '' ?>>JRKV</option>
                        </select>
                        <?php if (isset($_SESSION['err']['jabatan'])): ?>
                            <small class="text-danger"><?= $_SESSION['err']['jabatan'] ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-secondary">Jenis Bantuan <span class="text-danger">(*Required)</span></label>
                        <select name="jenis_bantuan" class="form-select">
                            <option value="">Pilih Jenis Bantuan</option>
                            <option value="Zakat Pelajar" <?= (($_SESSION['old']['jenis_bantuan'] ?? '') == 'Zakat Pelajar') ? 'selected' : '' ?>>Zakat Pelajar</option>
                            <option value="Tabung Kebajikan" <?= (($_SESSION['old']['jenis_bantuan'] ?? '') == 'Tabung Kebajikan') ? 'selected' : '' ?>>Tabung Kebajikan</option>
                        </select>
                        <?php if (isset($_SESSION['err']['jenis_bantuan'])): ?>
                            <small class="text-danger"><?= $_SESSION['err']['jenis_bantuan'] ?></small>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-submit-blue w-100">Hantar Permohonan</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
<?php unset($_SESSION['err'], $_SESSION['old']); ?>