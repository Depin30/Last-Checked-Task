<?php

// super global variable
// $_GET['nama input'] = ambil data get
// $-POST['nama input'] = ambil data post

// shortland if else

$umur = 17;
if ($umur < 18){
    echo "tidak dapat ktp";
}else{
    echo "dapat ktp";
}

// shortland if else

$ya = ($umur < 18) ? "tidak dapat ktp" : "dapet ktp";
echo $ya;

?>