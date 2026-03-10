<?php include 'system.php';//include = mencegah app jalan ketika error
//require = mau error mau engga tetap jalan appnya

?>


<html>
    <head>
        <title>Luas Persegi</title>
    </head>
    <body>
        <h1>sisi = <?= cek_data("sisi"); ?></h1>
        <h1>Hasil = <?= luas_persegi("sisi"); ?></h1>
        <hr>
        <form action="" method="get">
            <label>sisi</label>
            <input type="number" name="sisi">
            <input type="submit" value="hasil"> 
        </form>
    </body>
</html>