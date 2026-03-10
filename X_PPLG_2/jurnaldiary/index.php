<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jurnal Diary Saya</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background-color: #f4f4f4; }
        .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #333; }
        .btn { padding: 8px 15px; text-decoration: none; color: white; border-radius: 4px; display: inline-block; margin-bottom: 10px;}
        .btn-tambah { background-color: #28a745; }
        .btn-edit { background-color: #ffc107; color: #333; }
        .btn-hapus { background-color: #dc3545; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #007bff; color: white; }
    </style>
</head>
<body>

<div class="container">
    <h1>📓 Jurnal Harian</h1>
    <a href="tambah.php" class="btn btn-tambah">+ Tambah Jurnal Baru</a>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Judul</th>
                <th>Isi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM diary ORDER BY tanggal DESC";
            $result = $conn->query($query);
            $no = 1;

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $no++ . "</td>";
                    echo "<td>" . date('d-m-Y H:i', strtotime($row['tanggal'])) . "</td>";
                    echo "<td>" . htmlspecialchars($row['judul']) . "</td>";
                    $isi = htmlspecialchars($row['isi']);
                    if(strlen($isi) > 50) $isi = substr($isi, 0, 50) . '...';
                    echo "<td>" . $isi . "</td>";
                    echo "<td>
                            <a href='edit.php?id=" . $row['id'] . "' class='btn btn-edit'>Edit</a>
                            <a href='hapus.php?id=" . $row['id'] . "' class='btn btn-hapus' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center'>Belum ada jurnal.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>