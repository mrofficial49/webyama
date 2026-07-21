<?php

//komentar 1
#komentar 2

/* ini adalah komentar 1 
komentar 2 
komentar 3 
komentar 4 */

echo "Belajar PHP";
echo "<br>";
echo "Belajar Web <br>";
print 'Belajar Mysql';
echo "<hr>";

//variabel user
$nama= "budi raharjo";
$kata= "selamat pagi";
echo "halo $kata $nama <br>";
echo 'halo '.$kata.' pak '.$nama.' ,silahkan belajar PHP hari ini';

//soal
//pak ferano bekerja sebagai tentara, beliau tinggal di depok, umurnya 30 tahun dengan berat 74.5 kg

$nama2="ferano";//datastring
$pekerjaan="tentara";
$alamat="depok";
$umur=30;//datainteger
$berat=74.5;//datafloat

echo 'pak '.$nama2.' bekerja sebagai '.$pekerjaan.', beliau tinggal di '.$alamat.'.umurnya'.$umur.' tahun dengan berat '.$berat.' kg';// titik adalah pembatas data string jika tidak ada lagi maka tidak diakhiri dengan titik

echo "<br>";
echo "pak $nama2 bekerja sebagai $pekerjaan beliau tinggal di $alamat umurnya $umur tahun dengan berat $berat kg";

//variable sistem
echo $_SERVER['SERVER_ADMIN'];
echo $_SERVER['SERVER_PORT'];
echo $_SERVER['DOCUMENT_ROOT'];
//$_GET dan $_POST

//variable konstanta
//define: untuk memanggilvariabel konstanta

define('PHI', 3.14); //PHI diameter 3.14
define ('PELAJARAN','laravel');
define ('DBSERVER',"localhost");

// cetak: 
echo '<br><br> matpel:' .PELAJARAN. '<br>';
echo '<br> server:' .DBSERVER. '<br>';
echo '<br> phi:' .PHI. '<br>';

//tipedata
$itungstring="belajar";
var_dump ($itungstring);
echo "<hr>";

$angka=12177;
$angka2=12.177;
var_dump($angka);
var_dump($angka2);
echo "<hr>";
$str="PaK FeRenO SEdanG BElajAr pHp";
echo "$str";
echo "<br>";
//Konversi huruf Variabel str jadi kapital
$besar=strtoupper($str);
$kecil=strtolower($str);
echo "<br>";
echo "$besar";
echo "<br>";
echo "$kecil";
echo "<br>";
echo ucwords($str);
echo "<br>";
echo lcfirst($str);

echo "<h3>Operator Aritmatika</h3>";
$a=10;
$b=4;
echo $a+$b. '<br>';


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sisipkan php di html</title>
</head>
<body>
    <br><hr>
    <h2>sisipkan php ke html</h2>
    <?php echo "ini adalah isi dari php"; ?>
    <br>
    <?= "ini adalah cara 2 isi dari php" ?>;
    
</body>
</html>