<?php
function cek_data($umur){
    //
    if (isset($_GET[$umur]) == true){
        if ($_GET[$umur] >= 18){
            echo "Dewasa";
        }
        else{
            echo "Kecil";
        }
    }
    else{
        echo "Belum Berumur";
    }
}
?>
<html>
    <head>
        <title>Cek Umur</title>
    </head>
    <body>
        <form action="" method="get">
            <label>Umur</label>
            <input type="text" name="umur">
            <input type="submit" value="cek umur">
        </form>
        <br>
        <button>
            <a href="http://localhost/X_PPLG_2/base7/index2.php">ulang</a>
        </button>
        <h1>
            <?php
            cek_data('umur');
            ?>
        </h1>
    </body>
</html>