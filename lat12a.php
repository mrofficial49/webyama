<!DOCTYPE html>
<html>
<head>
    <title>Form Belanja</title>
</head>
<body>

<form method="GET" action="">
<table border="1" align="center" cellpadding="8">
    <tr bgcolor="khaki">
        <th colspan="2">FORM BELANJA</th>
    </tr>

    <tr>
        <td>Nama Pembeli</td>
        <td><input type="text" name="nama" required></td>
    </tr>

    <tr>
        <td>Nama Barang</td>
        <td>
            <select name="barang">
                <option value="">-- Pilih Barang --</option>
                <option value="Laptop">Laptop</option>
                <option value="Printer">Printer</option>
                <option value="Mouse">Mouse</option>
                <option value="Keyboard">Keyboard</option>
                <option value="Flashdisk">Flashdisk</option>
            </select>
        </td>
    </tr>

    <tr>
        <td>Jumlah Beli</td>
        <td><input type="number" name="jumlah" min="1" required></td>
    </tr>

    <tr bgcolor="khaki">
        <th colspan="2">
            <input type="submit" name="proses" value="Hitung">
            <input type="reset" value="Batal">
        </th>
    </tr>
</table>
</form>

<?php

if(isset($_GET['proses'])){

    $nama = $_GET['nama'];
    $barang = $_GET['barang'];
    $jumlah = $_GET['jumlah'];

    // Menentukan Harga Satuan (Switch Case)
    switch($barang){
        case "Laptop":
            $harga = 7000000;
            break;

        case "Printer":
            $harga = 1500000;
            break;

        case "Mouse":
            $harga = 100000;
            break;

        case "Keyboard":
            $harga = 250000;
            break;

        case "Flashdisk":
            $harga = 80000;
            break;

        default:
            $harga = 0;
    }

    // Perhitungan
    $total = $harga * $jumlah;
    $diskon = 0.20 * $total;
    $ppn = 0.10 * ($total - $diskon);
    $bersih = ($total - $diskon) + $ppn;

    echo "<br>";

    echo "<table border='1' align='center' cellpadding='8'>";
    echo "<tr bgcolor='lightgreen'><th colspan='2'>HASIL PERHITUNGAN</th></tr>";

    echo "<tr><td>Nama Pembeli</td><td>$nama</td></tr>";
    echo "<tr><td>Barang</td><td>$barang</td></tr>";
    echo "<tr><td>Harga Satuan</td><td>Rp ".number_format($harga,0,',','.')."</td></tr>";
    echo "<tr><td>Jumlah Beli</td><td>$jumlah</td></tr>";
    echo "<tr><td>Total Belanja</td><td>Rp ".number_format($total,0,',','.')."</td></tr>";
    echo "<tr><td>Diskon (20%)</td><td>Rp ".number_format($diskon,0,',','.')."</td></tr>";
    echo "<tr><td>PPN (10%)</td><td>Rp ".number_format($ppn,0,',','.')."</td></tr>";
    echo "<tr bgcolor='yellow'><td><b>Harga Bersih</b></td><td><b>Rp ".number_format($bersih,0,',','.')."</b></td></tr>";
    echo "</table>";
}

?>

</body>
</html>