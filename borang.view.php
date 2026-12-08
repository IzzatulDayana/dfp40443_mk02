<?php
$bootstrap_url = "https://" . "cdn.jsdelivr.net" . "/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css";
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Bantuan</title>
    <link rel="stylesheet" href="<?php echo $bootstrap_url; ?>">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-7">
                
                <!-- Kanan atas: 3 button sahaja -->
                <div class="d-flex justify-content-end gap-2 mb-3">
                    <a href="index.php?sumber=session" class="btn btn-outline-primary btn-sm">Session</a>
                    <a href="index.php?sumber=cookies" class="btn btn-outline-primary btn-sm">Cookies</a>
                    <a href="index.php?sumber=mysql" class="btn btn-outline-primary btn-sm">MySQL</a>
                </div>

                <!-- Kotak Utama (Card) -->
                <div class="card shadow-sm border-0">
                    <!-- Kotak Header -->
                    <div class="card-header bg-primary text-white py-3">
                        <h4 class="mb-0 text-center">Borang Permohonan Bantuan</h4>
                    </div>

                    <!-- Kotak Body -->
                    <div class="card-body p-4">
                        <form action="proses.php" method="POST" novalidate>
                            <!-- Nama Penuh -->
                            <div class="mb-3">
                                <label for="nama" class="form-label fw-semibold">Nama Penuh <span class="text-danger">*</span></label>
                                <input type="text" class="form-control <?php echo isset($errors['nama']) ? 'is-invalid' : ''; ?>" id="nama" name="nama" value="<?php echo htmlspecialchars($nama); ?>">
                                <?php if (isset($errors['nama'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['nama']; ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- Nombor Kad Pengenalan & Nombor Telefon -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nokp" class="form-label fw-semibold">Nombor Kad Pengenalan <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control <?php echo isset($errors['nokp']) ? 'is-invalid' : ''; ?>" id="nokp" name="nokp" value="<?php echo htmlspecialchars($nokp); ?>">
                                    <?php if (isset($errors['nokp'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['nokp']; ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="notel" class="form-label fw-semibold">Nombor Telefon <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control <?php echo isset($errors['notel']) ? 'is-invalid' : ''; ?>" id="notel" name="notel" value="<?php echo htmlspecialchars($notel); ?>">
                                    <?php if (isset($errors['notel'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['notel']; ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- E-mel & Pendapatan -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="emel" class="form-label fw-semibold">E-mel <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control <?php echo isset($errors['emel']) ? 'is-invalid' : ''; ?>" id="emel" name="emel" value="<?php echo htmlspecialchars($emel); ?>">
                                    <?php if (isset($errors['emel'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['emel']; ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="pendapatan" class="form-label fw-semibold">Pendapatan Isi Rumah (RM) <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control <?php echo isset($errors['pendapatan']) ? 'is-invalid' : ''; ?>" id="pendapatan" name="pendapatan" value="<?php echo htmlspecialchars($pendapatan); ?>">
                                    <?php if (isset($errors['pendapatan'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['pendapatan']; ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Alamat Rumah -->
                            <div class="mb-4">
                                <label for="alamat" class="form-label fw-semibold">Alamat Rumah <span class="text-danger">*</span></label>
                                <textarea class="form-control <?php echo isset($errors['alamat']) ? 'is-invalid' : ''; ?>" id="alamat" name="alamat" rows="3"><?php echo htmlspecialchars($alamat); ?></textarea>
                                <?php if (isset($errors['alamat'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['alamat']; ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- Button Submit -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>