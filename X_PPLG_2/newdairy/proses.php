<?php
function db(){
    global $koneksi;
    $koneksi = mysqli_connect("localhost","root","root","db_diary");
    return $koneksi;
}

function tambah($judul, $isi){
    $query = "INSERT INTO diary VALUES(NULL, CURRENT_TIMESTAMP, '$judul', '$isi')";
    mysqli_query(db(), $query);
    ?>
    <script>
    alert('Data telah ditambahkan');
    location.href="index.php";
    </script>";
    <?php
}

function rubah($id, $judul_baru, $isi_baru){
    $query = "UPDATE diary SET judul = '$judul_baru', isi = '$isi_baru' WHERE id = $id";
    
    mysqli_query(db(), $query);
    ?>
    <script>
        alert('Data telah dirubah!');
        location.href="index.php";
    </script>
    <?php
}

function hapus($id){
    $query = "DELETE FROM diary WHERE id = '$id'";
    mysqli_query(db(), $query);
}

function cek_data($data){
    if(isset($_GET[$data]) == true){
        if($_GET[$data] == null){
            return 0;
        }else{
            return $_GET[$data];
        }
    }else{
        return 0;
    }
}

function tampil(){
    $query = "SELECT * FROM diary ORDER BY tanggal DESC";
    return mysqli_query(db(), $query);
}

if (cek_data("dor") == "tambah"){
    tambah(cek_data("judul"), cek_data("isi"));
}else if(cek_data("dor") == "rubah"){
    rubah(cek_data("id"), cek_data("judul_baru"), cek_data("isi_baru"));
}
 
?>
