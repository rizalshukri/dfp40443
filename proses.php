
<?php
session_start();

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "borang_permohonan1"
);

if (!$conn) {
    die("Sambungan database gagal: " . mysqli_connect_error());
}

$nama = trim($_POST['nama'] ?? '');
$ic = trim($_POST['ic'] ?? '');
$email = trim($_POST['email'] ?? '');
$tarikh = $_POST['tarikh'] ?? '';
$masa = $_POST['masa'] ?? '';
$sebab = trim($_POST['sebab'] ?? '');

$errors = [];

// VALIDATION NAMA
if ($nama == '') {
    $errors['nama'] = 'Sila isi nama penuh.';
}

// VALIDATION IC
if ($ic == '') {
    $errors['ic'] = 'Sila isi nombor kad pengenalan.';
} elseif (!ctype_digit($ic)) {
    $errors['ic'] = 'Nombor kad pengenalan mestilah angka semata-mata.';
} elseif (strlen($ic) != 12) {
    $errors['ic'] = 'Nombor kad pengenalan mestilah 12 digit.';
}

// VALIDATION EMAIL
if ($email == '') {
    $errors['email'] = 'Sila isi e-mel anda.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'E-mel anda tidak lengkap.';
}

// VALIDATION TARIKH
if ($tarikh == '') {
    $errors['tarikh'] = 'Sila pilih tarikh permohonan.';
}

// VALIDATION MASA
if ($masa == '') {
    $errors['masa'] = 'Sila pilih masa bangun.';
}

// VALIDATION SEBAB
if ($sebab == '') {
    $errors['sebab'] = 'Sila isi sebab permohonan.';
}

// JIKA ADA ERROR
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;

    $_SESSION['old'] = [
        'nama' => $nama,
        'ic' => $ic,
        'email' => $email,
        'tarikh' => $tarikh,
        'masa' => $masa,
        'sebab' => $sebab
    ];

    mysqli_close($conn);

    header('Location: index.php');
    exit;
}

// SIMPAN DALAM SESSION
$_SESSION['permohonan'] = [
    'nama' => $nama,
    'ic' => $ic,
    'email' => $email,
    'tarikh' => $tarikh,
    'masa' => $masa,
    'sebab' => $sebab
];

// SIMPAN DALAM COOKIES
setcookie('nama', $nama, time() + (86400 * 30), '/');
setcookie('ic', $ic, time() + (86400 * 30), '/');
setcookie('email', $email, time() + (86400 * 30), '/');
setcookie('tarikh', $tarikh, time() + (86400 * 30), '/');
setcookie('masa', $masa, time() + (86400 * 30), '/');
setcookie('sebab', $sebab, time() + (86400 * 30), '/');

// SIMPAN DALAM MYSQL

$check = mysqli_query(
    $conn,
    "SELECT id FROM permohonan ORDER BY id ASC LIMIT 1"
);

if (!$check) {
    die("Ralat database: " . mysqli_error($conn));
}

if (mysqli_num_rows($check) > 0) {

    // UPDATE REKOD SEDIA ADA

    $row = mysqli_fetch_assoc($check);
    $id = $row['id'];

    $sql = "UPDATE permohonan
            SET nama=?, ic=?, email=?, tarikh=?, masa=?, sebab=?
            WHERE id=?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssssssi",
        $nama,
        $ic,
        $email,
        $tarikh,
        $masa,
        $sebab,
        $id
    );

} else {

    // INSERT REKOD PERTAMA

    $sql = "INSERT INTO permohonan
            (nama, ic, email, tarikh, masa, sebab)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssssss",
        $nama,
        $ic,
        $email,
        $tarikh,
        $masa,
        $sebab
    );
}

// JALANKAN QUERY

if (mysqli_stmt_execute($stmt)) {

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    header('Location: index.php?source=mysql&status=success');
    exit;

} else {

    die("Gagal menyimpan data: " . mysqli_stmt_error($stmt));

}

?>
