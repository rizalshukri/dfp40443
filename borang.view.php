
<!DOCTYPE html>
<html lang="ms">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow mx-auto"
         style="max-width: 650px;">

        <div class="card-body">

            <!-- 3 BUTTON SAHAJA -->

            <div class="d-flex justify-content-end gap-2 mb-4">

                <a href="index.php?source=session"
                   class="btn btn-primary">
                    Session
                </a>

                <a href="index.php?source=cookies"
                   class="btn btn-success">
                    Cookies
                </a>

                <a href="index.php?source=mysql"
                   class="btn btn-warning">
                    MySQL
                </a>

            </div>

            <!-- MESEJ BERJAYA -->

            <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>

                <div class="alert alert-success">
                    Permohonan anda berjaya disimpan!
                </div>

            <?php endif; ?>

            <!-- TAJUK -->

            <h2 class="text-center mb-4">
                Borang Permohonan Bangun Awal
            </h2>

            <!-- BORANG -->

            <form action="proses.php" method="POST">

                <!-- NAMA -->

                <div class="mb-3">

                    <label class="form-label">
                        Nama Penuh
                        <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        value="<?= htmlspecialchars($data["nama"]) ?>">

                    <?php if (isset($errors['nama'])): ?>
                        <div class="text-danger">
                            <?= htmlspecialchars($errors['nama']) ?>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- IC -->

                <div class="mb-3">

                    <label class="form-label">
                        Nombor Kad Pengenalan
                        <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="ic"
                        class="form-control"
                        value="<?= htmlspecialchars($data["ic"]) ?>">

                    <?php if (isset($errors['ic'])): ?>
                        <div class="text-danger">
                            <?= htmlspecialchars($errors['ic']) ?>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- EMAIL -->

                <div class="mb-3">

                    <label class="form-label">
                        E-mel
                        <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="email"
                        class="form-control"
                        value="<?= htmlspecialchars($data["email"]) ?>">

                    <?php if (isset($errors['email'])): ?>
                        <div class="text-danger">
                            <?= htmlspecialchars($errors['email']) ?>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- TARIKH -->

                <div class="mb-3">

                    <label class="form-label">
                        Tarikh Permohonan
                        <span class="text-danger">*</span>
                    </label>

                    <input
                        type="date"
                        name="tarikh"
                        class="form-control"
                        value="<?= htmlspecialchars($data["tarikh"]) ?>">

                    <?php if (isset($errors['tarikh'])): ?>
                        <div class="text-danger">
                            <?= htmlspecialchars($errors['tarikh']) ?>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- MASA -->

                <div class="mb-3">

                    <label class="form-label">
                        Masa Bangun
                        <span class="text-danger">*</span>
                    </label>

                    <input
                        type="time"
                        name="masa"
                        class="form-control"
                        value="<?= htmlspecialchars($data["masa"]) ?>">

                    <?php if (isset($errors['masa'])): ?>
                        <div class="text-danger">
                            <?= htmlspecialchars($errors['masa']) ?>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- SEBAB -->

                <div class="mb-3">

                    <label class="form-label">
                        Sebab Permohonan
                        <span class="text-danger">*</span>
                    </label>

                    <textarea
                        name="sebab"
                        class="form-control"
                        rows="4"><?= htmlspecialchars($data["sebab"]) ?></textarea>

                    <?php if (isset($errors['sebab'])): ?>
                        <div class="text-danger">
                            <?= htmlspecialchars($errors['sebab']) ?>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- SUBMIT -->

                <div class="d-grid">

                    <button
                        type="submit"
                        class="btn btn-primary">

                        Submit

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>
