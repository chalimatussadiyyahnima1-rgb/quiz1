
<?php
class Buku {

    public static $jumlahDibuat = 0;

    public static function judulValid($judul) {
        return trim($judul) !== "";
    }

    public static function tambahBuku() {
        self::$jumlahDibuat++;
    }

    public static function getJumlahDibuat() {
        return self::$jumlahDibuat;
    }
}

$valid = Buku::judulValid("Proyek Buku");
$kosong = Buku::judulValid(" ");

Buku::tambahBuku();
Buku::tambahBuku();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Proyek Manajemen Buku</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f3f5f9;
    color: #263247;
}

header {
    background: #243b64;
    color: white;
    padding: 25px 40px;
}

.container {
    max-width: 950px;
    margin: 35px auto;
    padding: 0 20px;
}

h2 {
    margin-bottom: 20px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    margin-bottom: 20px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.06);
}

.hasil {
    display: flex;
    justify-content: space-between;
    padding: 15px 0;
    border-bottom: 1px solid #eee;
}

.nilai {
    color: #218653;
    font-weight: bold;
}

.jumlah {
    font-size: 35px;
    font-weight: bold;
    color: #243b64;
}

footer {
    text-align: center;
    padding: 20px;
    color: #777;
}
</style>
</head>

<body>

<header>
    <h1>Manajemen Buku</h1>
    <p>Pengujian OOP PHP - Static Method</p>
</header>

<div class="container">

    <div class="card">
        <h2>Hasil Pengujian</h2>

        <div class="hasil">
            Validasi judul benar
            <span class="nilai">
                <?= $valid ? "TRUE" : "FALSE" ?>
            </span>
        </div>

        <div class="hasil">
            Validasi judul kosong
            <span class="nilai">
                <?= $kosong ? "TRUE" : "FALSE" ?>
            </span>
        </div>
    </div>

    <div class="card">
        <h2>Jumlah Buku Dibuat</h2>
        <div class="jumlah">
            <?= Buku::getJumlahDibuat() ?>
        </div>
        <p>Total objek pengujian: 2</p>
    </div>

    <div class="card">
        <h2>Static Property</h2>
        <div class="hasil">
            Buku::$jumlahDibuat
            <span class="nilai">
                <?= Buku::$jumlahDibuat ?>
            </span>
        </div>
    </div>

</div>

<footer>
    Proyek Buku | OOP PHP
</footer>

</body>
</html>
