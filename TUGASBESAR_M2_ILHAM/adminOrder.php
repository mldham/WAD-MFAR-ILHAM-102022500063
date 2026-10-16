<?php

include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $idPesanan = isset($_POST['id_pesanan']) ? intval($_POST['id_pesanan']) : 0;
    $totalBerat = isset($_POST['total_berat']) ? intval($_POST['total_berat']) : 0;
    $totalHarga = isset($_POST['total_harga']) ? intval($_POST['total_harga']) : 0;
    $status = isset($_POST['status']) ? $_POST['status'] : "";

    if ($idPesanan <= 0) {
        die("ID pesanan tidak valid.");
    }

    if ($totalBerat < 0 || $totalHarga < 0) {
        die("Data tidak boleh kurang dari 0.");
    }

    $statusYangBoleh = ["pending", "proses", "selesai"];

    if (!in_array($status, $statusYangBoleh)) {
        die("Status tidak valid.");
    }

    $sqlUpdate = "UPDATE data_pesanan
                  SET total_berat = ?,
                      total_harga = ?,
                        status = ?
                  WHERE id_pesanan = ?";

    $stmtUpdate = $conn->prepare($sqlUpdate);

    if (!$stmtUpdate) {
        die("Gagal menyiapkan query: " . $conn->error);
    }

    $stmtUpdate->bind_param(
        "iisi",
        $totalBerat,
        $totalHarga,
        $status,
        $idPesanan
    );

    if (!$stmtUpdate->execute()) {
        die("Gagal menyimpan data: " . $stmtUpdate->error);
    }

    $stmtUpdate->close();

    header("Location: adminOrder.php");
    exit();
}

$sql = "SELECT
            data_pesanan.id_pesanan,
            pelanggan.nama,
            data_pesanan.layanan,
            data_pesanan.total_berat,
            data_pesanan.total_harga,
            data_pesanan.status
        FROM data_pesanan
        INNER JOIN pelanggan
        ON data_pesanan.id_pelanggan = pelanggan.id_pelanggan
        ORDER BY data_pesanan.id_pesanan ASC";

$result = $conn->query($sql);

if (!$result) {
    die("Query error: " . $conn->error);
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Laundry Abah</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            padding: 40px;
        }

        .isi {
            max-width: 1200px;
            margin: auto;
        }

        .judul {
            margin-bottom: 25px;
        }

        .judul h1 {
            font-size: 28px;
            margin-bottom: 5px;
        }

        .judul p {
            color: #777;
        }

        .kotak-tabel {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f1f3f6;
            padding: 14px;
            text-align: left;
            font-size: 14px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        input,
        select {
            width: 100%;
            padding: 9px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        .tombol-simpan {
            background: #222;
            color: white;
            border: none;
            padding: 9px 14px;
            border-radius: 6px;
            cursor: pointer;
        }

        .tombol-simpan:hover {
            background: #444;
        }

        .kosong {
            text-align: center;
            padding: 30px;
            color: #777;
        }

    </style>

</head>

<body>

    <div class="isi">
        <div class="kotak-tabel">

            <table>

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Layanan</th>
                        <th>Total Berat</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if ($result->num_rows > 0) { ?>
                        <?php while ($row = $result->fetch_assoc()) { ?>
                            <tr>

                                <form action="adminOrder.php" method="POST">
                                    <td>
                                        <?php echo htmlspecialchars($row['id_pesanan']); ?>

                                        <input
                                            type="hidden"
                                            name="id_pesanan"
                                            value="<?php echo $row['id_pesanan']; ?>"
                                        >
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row['nama']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row['layanan']); ?>
                                    </td>

                                    <td>

                                        <input
                                            type="number"
                                            name="total_berat"
                                            value="<?php echo $row['total_berat'] ?? 0; ?>"
                                            min="0"
                                        >

                                    </td>

                                    <td>

                                        <input
                                            type="number"
                                            name="total_harga"
                                            value="<?php echo $row['total_harga'] ?? 0; ?>"
                                            min="0"
                                        >

                                    </td>

                                    <td>

                                        <select name="status">

                                            <option
                                                value="pending"
                                                <?php
                                                if ($row['status'] == 'pending') {
                                                    echo 'selected';
                                                }
                                                ?>
                                            >
                                                Pending
                                            </option>

                                            <option
                                                value="proses"
                                                <?php
                                                if ($row['status'] == 'proses') {
                                                    echo 'selected';
                                                }
                                                ?>
                                            >
                                                Proses
                                            </option>

                                            <option
                                                value="selesai"
                                                <?php
                                                if ($row['status'] == 'selesai') {
                                                    echo 'selected';
                                                }
                                                ?>
                                            >
                                                Selesai
                                            </option>

                                        </select>

                                    </td>

                                    <td>

                                        <button
                                            type="submit"
                                            class="tombol-simpan"
                                        >
                                            Simpan
                                        </button>

                                    </td>

                                </form>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="7" class="kosong">
                                Belum ada orderan.
                            </td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</body>

</html>