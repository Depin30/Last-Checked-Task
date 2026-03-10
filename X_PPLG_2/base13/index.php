<?php include 'proses.php'; 
if (cek_data_get("status") == "imigran"){
    echo "
    <script>
    alert('JANGAN MASUK, ADA HEWAN BUAS!')
    </script>
    ";
}
?>
<html>
<head>
    <title>login dan register menggunakan mysql</title>
</head>
<body>
    <h1>daftar</h1>
    <form action="" method="post">
        <label for="">username</label>
        <input type="text" name="user">
        <br>
         <label for="">password</label>
          <input type="password" name="pass">
        <br>
        <input type="submit" name="dor" value="Login">
</form>
<h2>tidak punya akun ? buat <a href="register.php">disini</a></h2>
</body>
</html>