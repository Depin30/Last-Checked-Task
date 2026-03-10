<?php
include 'koneksi.php';

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];

    $stmt = $conn->prepare("INSERT INTO diary (judul, isi) VALUES (?, ?)");
    $stmt->bind_param("ss", $judul, $isi);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        $pesan = "Gagal menambahkan: " . $conn->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Jurnal</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        form { max-width: 500px; margin: auto; background: #fff; padding: 20px; border: 1px solid #ccc; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; }
        button { background: #28a745; color: white; padding: 10px; border: none; cursor: pointer; }
        .kembali { display: block; margin-top: 10px; text-decoration: none; color: #333; }
    </style>
</head>
<body>

    <form method="POST">
        <h2>Tambah Jurnal Baru</h2>
        <?php if($pesan): ?><p style="color:red"><?= $ pesan ?></p><?php endif; ?>
        
        <label>Judul:</label>
        <input type="text" name="judul" required>

        <label>Isi:</label>
        <textarea name="isi" rows="5" required></textarea>

        <button type="submit">Simpan</button>
        <a href="index.php" class="kembali">← Kembali</a>
    </form>

</body>
</html>