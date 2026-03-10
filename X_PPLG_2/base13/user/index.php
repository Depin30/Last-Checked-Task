<?php
session_start(); //salalu dipake tiap session
// jika session kunci adalah kosong
if(isset($_SESSION) == TRUE){
    header("location:../index.php?status=imigran");
    if($_SESSION["kunci"] == "kosong"){
        header("location:../index.php");
    }
}
?>

<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h1>Selamat Datang</h1>
    <h2>Dashboard</h2>
</body>
</html>