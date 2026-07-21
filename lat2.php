<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Input KTP</title>
</head>
<body>

<form action="" method="get">
    Masukkan Umur :
    <input type="number" name="umur" required>
    <input type="submit" name="proses" value="Proses">
</form>

<?php
// IF ELSE

if (isset($_GET['proses'])) {

    $umur = $_GET['umur'];
    if ($umur >= 50) {
        echo "Anda mendapatkan KTP Lansia";
    } elseif ($umur >= 40) {
        echo "Anda mendapatkan KTP Pra Lansia";
    } elseif ($umur >= 30) {
        echo "Anda mendapatkan KTP Dewasa";
    } elseif ($umur >= 20) {
        echo "Anda mendapatkan KTP Remaja";
    } elseif ($umur >= 5) {
        echo "Anda mendapatkan KTP Anak";
    } else {
        echo "Tidak mendapatkan KTP";
    }
}
?>

<hr>

<?php
// SWITCH CASE 1 (Ukuran Baju)

$baju = "L";      // Nilai contoh
$baju = strtolower($baju);

switch ($baju) {
    case "l":
        echo "Large";
        break;

    case "m":
        echo "Medium";
        break;

    case "xl":
        echo "Extra Large";
        break;

    default:
        echo "Small";
        break;
}

echo "<hr>";

// SWITCH CASE 2 (Nilai)

$nilai = 80;
switch (true) {

    case ($nilai <= 70):
        echo "$nilai : Nilai Cukup";
        break;

    case ($nilai <= 80):
        echo "$nilai : Nilai Memuaskan";
        break;

    case ($nilai <= 100):
        echo "$nilai : Nilai Sangat Memuaskan";
        break;

    default:
        echo "Nilai tidak valid";
        break;
}
echo "<hr>";

//fungsi if
$n1=2;
if($n1 >5){
    echo "Baik";
}
else {
    echo "Buruk";
}
echo "<hr>";
//fungsi ternary
$n1k=7; //input nilai
echo $n1k>5 ? 'Baik' : 'Buruk';
?>

</body>
</html>