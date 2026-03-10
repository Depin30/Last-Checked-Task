<?php
include 'koneksi.php';

$id = $_GET['id'];
$query = "SELECT * FROM diary WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];

    $stmt_update = $conn->prepare("UPDATE diary SET judul = ?, isi = ? WHERE id = ?");
    $stmt_update->bind_param("ssi", $judul, $isi, $id);

    if ($stmt_update->execute()) {
        header("Location: index.php");
        exit();
    }
    $stmt_update->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Jurnal</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        form { max-width: 500px; margin: auto; background: #fff; padding: 20px; border: 1px solid #ccc; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; }
        button { background: #ffc107; color: #333; padding: 10px; border: none; cursor: pointer; }
        .kembali { display: block; margin-top: 10px; text-decoration: none; color: #333; }
    </style>
</head>
<body>

    <form method="POST">
        <h2>Edit Jurnal</h2>
        
        <label>Judul:</label>
        <input type="text" name="judul" value="<?= htmlspecialchars($row['judul']) ?>" required>

        <label>Isi:</label>
        <textarea name="isi" rows="5" required><?= htmlspecialchars($row['isi']) ?></textarea>

        <button type="submit">Update</button>
        <a href="index.php" class="kembali">← Kembali</a>
    </form>

</body>
</html>