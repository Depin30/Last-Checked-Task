<?php include 'system.php';//include = mencegah app jalan ketika error
//require = mau error mau engga tetap jalan appnya

?>


<html>
    <head>
        <title>Luas Lingkaran</title>
    </head>
    <body>
        <h1>Ruas = <?= cek_data("ruas"); ?></h1>
        <h1>Hasil = <?= luas_lingkaran("ruas"); ?></h1>
        <hr>
        <form action="" method="get">
            <label>ruas</label>
            <input type="number" name="ruas">
            <input type="submit" value="hasil"> 
        </form>
    </body>
</html>