<?php
$siswa = "Fereno";
$matkul = "PHP";
$nilai = 20;

// Ternary
$ket = ($nilai >= 60) ? "Lulus" : "Gagal";

// Menentukan Grade
if ($nilai >= 85 && $nilai <= 100) {
    $grade = "A";
} elseif ($nilai >= 75 && $nilai <= 84) {
    $grade = "B";
} elseif ($nilai >= 60 && $nilai <= 74) {
    $grade = "C";
} elseif ($nilai >= 50 && $nilai <= 59) {
    $grade = "D";
} else {
    $grade = "E";
}

// Menentukan Predikat
switch ($grade) {
    case "A":
        $predikat = "Sangat Memuaskan";
        break;

    case "B":
        $predikat = "Memuaskan";
        break;

    case "C":
        $predikat = "Cukup";
        break;

    case "D":
        $predikat = "Kurang";
        break;

    default:
        $predikat = "Drop Out";
        break;
}

// Menampilkan Hasil
echo "<h3>Hasil Penilaian</h3>";
echo "Nama Siswa : " . $siswa . "<br>";
echo "Mata Kuliah : " . $matkul . "<br>";
echo "Nilai : " . $nilai . "<br>";
echo "Keterangan : " . $ket . "<br>";
echo "Grade : " . $grade . "<br>";
echo "Predikat : " . $predikat;
?>