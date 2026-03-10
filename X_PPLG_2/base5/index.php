<?php
// include = ambil file php, dari mulai variabel
// sampai outputnya

include "db.php";

$data = mysqli_query(
    $db_connect,
    "SELECT * FROM jadwal"
);
  
?>

<html>
  <head>
    <title>Guru Kesayanngan</title>
  </head>  
    <body>
        <h1>Daftar Guru</h1>
        <a href="tambah.php">Tambah Data</a>
        <table border = 1>
            <tr>
                <th>No</th>
                <th>mata_pelajaran</th>
                <th>nama_guru</th>
                <th>hari</th>
            </tr>
            <?php
            foreach ($data as $x){
                 ?>
                 <tr>
                    <td><?=$x["No"]?></td>
                    <td><?=$x["mata_pelajaran"]?></td>
                    <td><?=$x["guru"]?></td>
                    <td><?=$x["hari"]?></td>
                 </tr>
               <?php
            };
            ?>
        </table>
    </body>
</html>