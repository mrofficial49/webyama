<?php
// ========================================
// KALKULATOR SEDERHANA PHP (GET)
// ========================================

// Mengambil nilai dari form
$a = $_GET['a'] ?? "";
$b = $_GET['b'] ?? "";
$hasil = "";
$tombol = $_GET['proses'] ?? "";

// Mengecek apakah tombol operasi ditekan
if (isset($_GET['proses'])) {

    // Operasi Penjumlahan
    if ($tombol == "tambah") {
        $hasil = $a + $b;
    }

    // Operasi Pengurangan
    elseif ($tombol == "kurang") {
        $hasil = $a - $b;
    }

    // Operasi Perkalian
    elseif ($tombol == "kali") {
        $hasil = $a * $b;
    }

    // Operasi Pembagian
    elseif ($tombol == "bagi") {

        // Mengecek agar tidak dibagi dengan nol
        if ($b != 0) {
            $hasil = $a / $b;
        } else {
            $hasil = "Tidak bisa dibagi 0";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Sederhana PHP</title>
</head>
<body>

<h2>KALKULATOR SEDERHANA</h2>
<hr>

<form action="" method="get">

    <!-- Input Angka Pertama -->
    Angka 1 :
    <input type="number" name="a" value="<?= $a ?>">

    <!-- Input Angka Kedua -->
    Angka 2 :
    <input type="number" name="b" value="<?= $b ?>">

    <!-- Menampilkan Hasil -->
    Hasil :
    <input type="text" value="<?= $hasil ?>" readonly>
    <hr>

    <!-- Tombol Operasi -->
    <button type="submit" name="proses" value="tambah">+</button>

    <button type="submit" name="proses" value="kurang">-</button>

    <button type="submit" name="proses" value="kali">×</button>

    <button type="submit" name="proses" value="bagi">÷</button>

    <!-- Tombol Menghapus Isi Form -->
    <input type="reset" value="Clear">

</form>

<hr>

<!-- <h3>Keterangan Program</h3>

<ul>
    <li><b>$_GET</b> : Mengambil data dari form dengan method <b>GET</b>.</li>
    <li><b>$a</b> : Menyimpan angka pertama.</li>
    <li><b>$b</b> : Menyimpan angka kedua.</li>
    <li><b>$hasil</b> : Menyimpan hasil perhitungan.</li>
    <li><b>$tombol</b> : Mengetahui tombol operasi yang ditekan.</li>
    <li><b>if</b> : Mengecek kondisi.</li>
    <li><b>elseif</b> : Memilih operasi (+, -, ×, ÷).</li>
    <li><b>readonly</b> : Kolom hasil hanya bisa dibaca, tidak bisa diedit.</li>
    <li><b>isset()</b> : Mengecek apakah tombol sudah ditekan.</li>
</ul> -->

</body>
</html>