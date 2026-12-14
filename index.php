
<?php
session_start();

$data = [
    "nama" => "",
    "ic" => "",
    "email" => "",
    "tarikh" => "",
    "masa" => "",
    "sebab" => ""
];

$errors = [];

// AMBIL ERROR DARIPADA PROSES.PHP
if (isset($_SESSION['errors'])) {
    $errors = $_SESSION['errors'];
    unset($_SESSION['errors']);
}

// AMBIL SEMULA DATA YANG USER ISI
if (isset($_SESSION['old'])) {
    $data = $_SESSION['old'];
    unset($_SESSION['old']);
}

// TENTUKAN SUMBER DATA
$source = $_GET["source"] ?? "";

// SESSION
if ($source == "session") {

    if (isset($_SESSION["permohonan"])) {
        $data = $_SESSION["permohonan"];
    }

}

// COOKIES
elseif ($source == "cookies") {

    $data["nama"] = $_COOKIE["nama"] ?? "";
    $data["ic"] = $_COOKIE["ic"] ?? "";
    $data["email"] = $_COOKIE["email"] ?? "";
    $data["tarikh"] = $_COOKIE["tarikh"] ?? "";
    $data["masa"] = $_COOKIE["masa"] ?? "";
    $data["sebab"] = $_COOKIE["sebab"] ?? "";

}

// MYSQL
elseif ($source == "mysql") {

    $conn = mysqli_connect(
        "localhost",
        "root",
        "",
        "borang_permohonan1"
    );

    if (!$conn) {
        die("Sambungan database gagal: " . mysqli_connect_error());
    }

    $sql = "SELECT * FROM permohonan LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Ralat database: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        $data["nama"] = $row["nama"];
        $data["ic"] = $row["ic"];
        $data["email"] = $row["email"];
        $data["tarikh"] = $row["tarikh"];
        $data["masa"] = $row["masa"];
        $data["sebab"] = $row["sebab"];

    }

    mysqli_close($conn);
}

// PAPARKAN INTERFACE
require 'borang.view.php';
?>
