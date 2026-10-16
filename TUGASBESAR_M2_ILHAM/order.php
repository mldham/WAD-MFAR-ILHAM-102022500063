<?php

include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: order.html');
    exit();
}   

$layanan = isset($_POST['layanan']) ? $_POST['layanan'] : "";
$namaPelanggan = isset($_POST['nama']) ? trim($_POST['nama']) : "";
$noWA = isset($_POST['telepon']) ? trim($_POST['telepon']) : "";
$tanggalPickUp = isset($_POST['tanggal']) ? $_POST['tanggal'] : "";
$alamatPickUp = isset($_POST['alamat']) ? trim($_POST['alamat']) : "";
$catatan = isset($_POST['catatan']) ? trim($_POST['catatan']) : "";

if (
    empty($layanan) ||
    empty($namaPelanggan) ||
    empty($noWA) ||
    empty($tanggalPickUp) ||
    empty($alamatPickUp)
) {
    die("Data belum lengkap. Silakan isi semua data yang wajib.");
}


$hargaKiloan = 7000;
$hargaExpress = 12000;
$hargaSepatu = 15000;
$hargaSelimut = 20000;

$harga = 0;

switch ($layanan) {

    case "Laundry Kiloan":
        $harga = $hargaKiloan;
        break;

    case "Laundry Express":
        $harga = $hargaExpress;
        break;

    case "Laundry Sepatu":
        $harga = $hargaSepatu;
        break;

    case "Laundry Selimut":
        $harga = $hargaSelimut;
        break;

    default:
        die("Layanan tidak valid.");
}

$alamatCek = strtolower($alamatPickUp);

if (stripos($alamatCek, 'bojongsoang') !== false) {
    $ongkir = 0;
} else {
    $ongkir = 2000;
}

$queryPelanggan = "
    INSERT INTO pelanggan 
    (nama, no_telepon)
    VALUES (?, ?)
";

$stmtPelanggan = $conn->prepare($queryPelanggan);

if (!$stmtPelanggan) {
    die("Gagal menyiapkan query pelanggan: " . $conn->error);
}

$stmtPelanggan->bind_param(
    "ss",
    $namaPelanggan,
    $noWA
);

if (!$stmtPelanggan->execute()) {
    die("Gagal menyimpan data pelanggan: " . $stmtPelanggan->error);
}

$idPelanggan = $conn->insert_id;

$stmtPelanggan->close();

$queryPesanan = "
    INSERT INTO data_pesanan
    (
        id_pelanggan,
        layanan,
        harga,
        no_telepon,
        tanggal_pickup,
        alamat,
        notes,
        ongkir
    )
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
";

$stmtPesanan = $conn->prepare($queryPesanan);

if (!$stmtPesanan) {
    die("Gagal menyiapkan query pesanan: " . $conn->error);
}

$stmtPesanan->bind_param(
    "isissssi",
    $idPelanggan,
    $layanan,
    $harga,
    $noWA,
    $tanggalPickUp,
    $alamatPickUp,
    $catatan,
    $ongkir
);


if ($stmtPesanan->execute()) {

    $idPesanan = $conn->insert_id;

    $stmtPesanan->close();
    header("Location: dataOrder.php");
    exit();

} else {

    die(
        "Gagal menyimpan pesanan ke database: "
        . $stmtPesanan->error
    );
}

?>  