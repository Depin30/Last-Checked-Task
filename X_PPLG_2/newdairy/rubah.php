<?php 
include 'proses.php';

$id = cek_data("id");

$query = "SELECT * FROM diary WHERE id = '$id'";
$data = mysqli_query(db(), $query);
$x = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Rubah Catatan</title>
    <link rel="stylesheet" href="styleee.css">
</head>
<body>
    <div class="edit-container">
        <h1>🔄 Rubah Catatan</h1>
      
        <form action="proses.php" method="get" class="rubah-form">
            <input type="hidden" name="id" value="<?= $x['id'];?>">
            
            <label>📝 Judul</label>
            <input type="text" name="judul_baru" value="<?= $x['id'];?>">
            
            <label>📄 Isi Catatan</label>
            <input type="text" name="isi_baru" value="<?= $x['id'];?>">
            
            <input type="submit" name="dor" value="rubah">
        </form>
        
        <a href="index.php" class="kembali-link">← Kembali</a>
    </div>
</body>
</html>