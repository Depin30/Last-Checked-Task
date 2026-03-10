<?php
function cek_data($data){
    // isset = cek apakah datanya sudah di cek
    if(isset($_GET[$data]) == true){
        // NULL = data yang dikirim kosong
        if($_GET[$data] == null){
            return 0;
        }else{
            return $_GET[$data];
        }   
        }else{
            return 0;
    }
}
function luas_segitiga($alas, $tinggi){
    return 0.5*cek_data($alas) * cek_data($tinggi);
}
function luas_persegi($sisi){
    return cek_data($sisi) * cek_data($sisi);
}
function luas_lingkaran($ruas){
    return 3.14 * cek_data($ruas) * cek_data($ruas);
}
?>