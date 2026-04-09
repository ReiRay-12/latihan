<?php
require 'config.php';

// if (!isset($_SESSION['username'])) {
//     header("Location: login.php");
//     exit;
// }
$datapengaduan = query("SELECT * FROM form_pengaduan");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
</head>
<body>
<a href="logout.php">Logout</a>

<h1>Data Laporan</h1>

<a href="lapor.php">buat Laporan</a>

<br><br>

<!-- <form action="" method="POST">
    <input type="text" name="keyword" size="40" autofocus placeholder="Masukan Keyword Pencarian" autocomplete="off">
    <button type="text" name="cari">Cari</button>
</form> -->

<br><br>


<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>NO</th>
        <th>Nama</th>
        <th>Bagian</th>
        <th>Jenis</th>
        <th>Deskripsi Kerusakan</th>
        <th>foto</th>
        <th>status</th>
    </tr>

    <?php $i = 1; ?>
    <?php foreach ($datapengaduan as $row): ?>
    <tr>
        <td><?= $i ?></td>
        <td><?= $row["nama_pelapor"]?></td>
        <td><?= $row["bagian"] ?></td>
        <td><?= $row["jenis"] ?></td>
        <td><?= $row["deskripsi"] ?></td>
        <td><img src="img/<?= $row["foto"]; ?>" width="100" height="100"></td>
        <td><select name="status">
            <option value="">-- Select --</option>

                        <option
                            <?= ($row["status"] == "Menunggu") ? 'selected' : ''; ?>>
                            Menunggu
                        </option>

                        <option 
                            <?= ($row["status"] == "Proses") ? 'selected' : ''; ?>>
                            Proses
                        </option>

                        <option 
                            <?= ($row ["status"] == "Selesai") ? 'selected' : ''; ?>>
                            Selesai
                        </option>
    </select>
        </td>
        <td>
            <a href="ubah.php?id=<?= $row['id']; ?>"> Ubah </a> | 
            <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('yakin?');"> Hapus</a>
        </td>

    </tr>
    <?php $i++; ?>
    <?php endforeach; ?>
</table>
</body>
</html>