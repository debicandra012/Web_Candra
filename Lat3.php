<?php
$siswa = "candra";
$matkul = "PHP";
$nilai = 80; //nilai yg di input

//jika nilai >=60. ket:lulus, selain itu ket:gagal
//ternary
$ket = ($nilai>=60) ? "lulus" : "gagal";


//jika nilainya >=85 dan <=100 grade A
//jika nilainya >=75 dan <=80 grade B
//jika nilainya >=65 dan <=70 grade C
//jika nilainya >=55 dan <=60 grade D
//selain itu grade E

if ($nilai >=85 && $nilai <=100){$grade="A";}
else if ($nilai >=75 && $nilai <=80){$grade="B";}
else if ($nilai >=65 && $nilai <70){$grade="C";}
else if ($nilai >=55 && $nilai <=60){$grade="D";}
else $grade="E";

//jika grade A maka predikat sangat memuaskan
//jika grade B maka predikat memuaskan
//jika grade C maka predikat cukup
//jika grade D maka predikat kurang
//jika grade E maka predikat jelek

switch($grade){
case "A":
$predikat="sangat memuaskan";
break;
case "B":
$predikat="memuaskan";
break;
default:
$predikat="jelek";}

echo"<hr>";

//cetak hasil inputan
echo $siswa."<br>";
echo $matkul."<br>";
echo $nilai."<br>";
echo $ket."<br>";