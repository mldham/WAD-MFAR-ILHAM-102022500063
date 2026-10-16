<?php

include 'connect.php';

$sql = "SELECT data_pesanan.id_pelanggan, pelanggan.nama , data_pesanan.layanan, data_pesanan.total_berat, data_pesanan.total_harga, data_pesanan.status FROM data_pesanan
        inner join pelanggan on data_pesanan.id_pelanggan = pelanggan.id_pelanggan";

$result = $conn->query($sql);

if (!$result) {
    die("Query error: " . $conn->error);
}

?>

<!doctype html>

<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Data Order Laundry</title>

<link rel="stylesheet" href="dataOrder.css" />

</head>

<body>
<header class="navbar">

    <img src="img/Logo.png" alt="" width="70" />

    <h2>
        <span style="color: #0284c7">LAUNDRY</span> ABAH
    </h2>

    <nav>
        <a href="index.html">Home</a>
        <a href="#">Layanan</a>
        <a href="#">Tentang</a>
        <a href="order.html" class="aktif">Order</a>
    </nav>

</header>


<div class="data">
    <div class="tabel">
    <table cellspacing="0">

        <thead>
            <tr>
                <th>ID Pelanggan</th>
                <th>Nama</th>
                <th>Layanan</th>
                <th>Total Berat</th>
                <th>Total Harga</th>
                <th>Status</th>
            </tr>
        </thead>


        <tbody>

            <?php if ($result->num_rows > 0) { ?>

                <?php while ($row = $result->fetch_assoc()) { ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($row['id_pelanggan']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['nama']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['layanan']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['total_berat']); ?>
                        </td>

                        <td>
                            Rp<?php echo number_format($row['total_harga'], 0, ',', '.'); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['status']); ?>
                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="5">Belum ada datanya</td>
                </tr>

            <?php } ?>

        </tbody>

    </table>
    </div>

</div>
```

</body>

</html>
