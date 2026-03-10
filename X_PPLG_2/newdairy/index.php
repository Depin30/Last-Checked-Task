<?php include 'proses.php'; ?>
<html>
<head>
    <title>Diary</title>
    <link rel="stylesheet" href="stylee.css">
</head>
<body>
    <h1>Tambah Catatan Diary</h1>
    <form action="" method="get">
        <label>Judul</label>
        <input type="text" name="judul">
        <label>Isi</label>
        <input type="text" name="isi">
        <input type="submit" name="dor" value="tambah">
    </form>
    <a href="index.php" class="btn-refresh">🔄 Refresh</a>
    <hr>
    <h1>Daftar Catatan</h1>
    <?php $num = 1; ?>
    <table border="1">
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Judul</th>
            <th>Isi</th>
            <th colspan="2">Aksi</th>
        </tr>
        <?php foreach(tampil() as $data){ ?>
            <tr>
                <td><?= $num; ?></td>
                <td><?= $data['tanggal']; ?></td>
                <td><?= $data['judul']; ?></td>
                <td><?= $data['isi']; ?></td>
                <td><a href="hapus.php?id=<?= $data['id']; ?>" class="btn-hapus">hapus</a></td>
                <td><a href="rubah.php?id=<?= $data['id']; ?>" class="btn-rubah">rubah</a></td>
            </tr>
        <?php $num++; } ?>
    </table>
</body>
</html>
