<?php
 //pengulagan angka
 for($x=0; $x<=10; $x++){
    echo $x.'<br>';
 }
echo"<hr>";
//pengulangan angka 10-1
for ($i = 10; $i >=0; $i--) {
    echo $i. "<br>";
}
?>

Tanggal Lahir:
<select name="tgl">
    <option value="">Tanggal</option>
    <?php
    for($tgl=1;$tgl<=31;$tgl++){
        echo "<option value=$tgl>$tgl</option>";
    }
    ?>
</select>

<?php
for($no=1;$no<=50;$no=$no+1){ //looping dengan for dari 1 s/d 100
//tentukan warna genap/ganjil dengan konsep ternary pada looping
//jika nomor modulus(%) 2 tidak ada sisa 0
//cara ternary
$warna = ($no % 2 == 0) ? 'yellow' : 'magenta';
echo "<tr bgcolor='$warna'>
<td>$no</td>
<td> Peserta $no</td>
<td> JL. Cilangkap Raya No.$no</td>
</tr>";

}
?>
