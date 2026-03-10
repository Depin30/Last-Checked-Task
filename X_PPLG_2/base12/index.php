<?php include 'proses.php'; ?>
<html>
    <head>
        <title>CRUD Function</title>
    <style>
        /* ===== CSS Tema Imlek (Merah & Emas, Elemen Cina Dibuat dengan Coding) ===== */

body {
    font-family: 'Noto Sans SC', Arial, sans-serif; /* Font Cina untuk nuansa Imlek */
    background: linear-gradient(to bottom, #ffe6e6, #ffcccc); /* Gradien merah muda untuk latar belakang */
    color: #333;
    margin: 0;
    padding: 20px;
    position: relative; /* Untuk elemen dekoratif */
}

/* Elemen Lampion: Dibuat dengan CSS sebagai bentuk oval merah dengan tali */
body::before {
    content: '';
    position: absolute;
    top: 10px;
    right: 10px;
    width: 80px;
    height: 100px;
    background: #dc2626; /* Merah untuk lampion */
    border-radius: 50% 50% 40% 40%; /* Bentuk oval seperti lampion */
    box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    animation: float 3s ease-in-out infinite; /* Animasi mengambang */
    z-index: -1; /* Agar tidak mengganggu konten */
}

/* Tali lampion: Garis hitam di atas */
body::before::after {
    content: '';
    position: absolute;
    top: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 4px;
    height: 20px;
    background: #333; /* Tali hitam */
}

/* Elemen Angpao: Dibuat dengan CSS sebagai amplop merah dengan lipatan */
h1::after {
    content: '';
    display: block;
    width: 100px;
    height: 60px;
    margin: 10px auto;
    background: #dc2626; /* Merah untuk angpao */
    border-radius: 5px;
    position: relative;
    box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    animation: bounce 2s infinite; /* Animasi memantul */
}

/* Lipatan atas angpao: Segitiga kecil emas */
h1::after::before {
    content: '';
    position: absolute;
    top: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 0;
    height: 0;
    border-left: 10px solid transparent;
    border-right: 10px solid transparent;
    border-bottom: 10px solid #fbbf24; /* Emas untuk lipatan */
}

h1 {
    text-align: center;
    color: #dc2626; /* Merah gelap untuk header */
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3); /* Bayangan untuk efek 3D */
    font-weight: bold;
    position: relative;
}

form {
    display: flex;
    gap: 10px;
    justify-content: center;
    margin-bottom: 20px;
}

input[type="text"] {
    padding: 8px;
    border-radius: 6px;
    border: 2px solid #fbbf24; /* Emas untuk border */
    background: white;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

input[type="submit"], button {
    padding: 8px 16px;
    border: none;
    border-radius: 6px;
    background: #dc2626; /* Merah untuk tombol utama */
    color: white;
    cursor: pointer;
    transition: 0.3s;
    font-weight: bold;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    position: relative; /* Untuk elemen angpao pada tombol */
}

/* Elemen Angpao Kecil pada Tombol: Amplop mini merah */
input[type="submit"]::before, button::before {
    content: '';
    position: absolute;
    top: -8px;
    right: -8px;
    width: 25px;
    height: 15px;
    background: #dc2626; /* Merah untuk angpao mini */
    border-radius: 3px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    animation: wiggle 1s infinite; /* Animasi bergoyang */
}

/* Lipatan mini pada angpao tombol */
input[type="submit"]::before::after, button::before::after {
    content: '';
    position: absolute;
    top: -3px;
    left: 50%;
    transform: translateX(-50%);
    width: 0;
    height: 0;
    border-left: 4px solid transparent;
    border-right: 4px solid transparent;
    border-bottom: 4px solid #fbbf24; /* Emas untuk lipatan mini */
}

input[type="submit"]:hover, button:hover {
    background: #b91c1c; /* Merah lebih gelap saat hover */
    transform: translateY(-2px); /* Efek angkat untuk tombol */
}

/* Tombol Refresh di Tengah */
a[href="index.php"] {
    display: block;
    width: fit-content;
    margin: 10px auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    border-radius: 8px;
    overflow: hidden;
}

th {
    background: linear-gradient(to right, #dc2626, #fbbf24); /* Gradien merah ke emas untuk header tabel */
    color: white;
    padding: 10px;
    font-weight: bold;
}

td {
    padding: 10px;
    text-align: center;
    border-bottom: 1px solid #fed7aa;
}

tr:hover {
    background: #ffe6e6; /* Merah muda saat hover */
    transition: background 0.3s;
}

a {
    text-decoration: none;
    color: white;
    padding: 5px 10px;
    border-radius: 5px;
    background: #dc2626; /* Merah untuk link */
    transition: 0.3s;
}

a:hover {
    background: #b91c1c; /* Merah gelap saat hover */
    transform: scale(1.05); /* Efek zoom kecil */
}

/* Animasi untuk elemen dekoratif */
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
    40% { transform: translateY(-10px); }
    60% { transform: translateY(-5px); }
}

@keyframes wiggle {
    0%, 100% { transform: rotate(0deg); }
    25% { transform: rotate(-5deg); }
    75% { transform: rotate(5deg); }
}

/* Animasi lampion pada tombol */
@keyframes lanternGlow {
    0% { box-shadow: 0 0 5px #fbbf24; }
    50% { box-shadow: 0 0 20px #fbbf24; }
    100% { box-shadow: 0 0 5px #fbbf24; }
}

input[type="submit"], button {
    animation: lanternGlow 2s infinite; /* Efek berkedip seperti lampion */
}
    </style>
    </head>
    <body>
        <h1>Tambah Sayur</h1>
        <form action="" method="get">
            <label>Sayur</label>
            <input type="text" name="sayur">
            <input type="submit" name="dor" value="tambah">
        </form>
        <a href="index.php">
            <button>Refresh</button>
        </a>
        <hr>
        <h1>Daftar Sayur</h1>
        <?php
        $num = 1;
        ?>
        <table border="1">
            <tr>
                <th>No</th>x
                <th>Nama Sayur</th>
                <th colspan="2">Aksi</th>
            </tr>
        <?php
        foreach(tampil() as $data){
            ?>
            <tr>
                <td><?= $num; ?></td>
                <td><?= $data['nama']; ?></td>
                <td><a href="hapus.php?id=<?= $data['id_sayur']; ?>">hapus</a></td>
                <td><a href="rubah.php?id=<?= $data['id_sayur']; ?>">rubah</a></td>
                
            </tr>
            <?php
            $num++;
        }
        ?>
         </table>
    </body>
</html>