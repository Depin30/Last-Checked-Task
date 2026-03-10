 <?php
 function box($a){
    echo $a;
 }

 // $data = parameter mengambil data dari luar6tj/''6t?t69"6t9*?986?'86t?/*T8^^  V
 function tampil($data){
     if (isset($_GET[$data]) == true){
            echo $_GET [$data];
    }else{
            echo "kata belum ada";
            }
 }
           
 ?>
<html>
    <head>
    </head>
    <body>
        <h1>
           <?php tampil('kata'); ?>
        </h1>
        <hr>
        <form action="" method="get">
            <label>masukkan kata</label>
            <input type="text" name="kata">
            <input type="submit" value="kirim">
        </form>
    </body>
</html>