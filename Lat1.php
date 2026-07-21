<?php

//komentar 1
#komentar 2
/* dan komentar 3 */

/*
ini adalah komentar 1
komentar 2
komentar 3
komentar 4
*/

echo "Belajar PHP<br>";
echo "Belajar WEB<br>";
print "Belajar MySQL";
echo "<hr>";

//variabel user
$nama = "debi candra";
$kata = "selamat pagi";
$kata2 = "belajar PHP";
echo "halo $nama";
echo "<hr>";

echo 'halo '.$nama.' apa kabar';
echo "<hr>";

//halo selamat pagi pak debi candra, silahkan belajar php hari ini
echo "halo $kata pak $nama silahkan $kata2 hari ini";
echo "<hr>";

//soal:
//pak candra bekerja sebagai tentara, beliau tinggal didepok.umurnya 30 tahun dengan berat 72kg
$nama2="candra";
$pekerjaan="tentara";
$alamat="depok";
$umur="30 tahun";
$berat="72kg";
echo ' halo pak '.$nama2.' bekerja sebagai '.$pekerjaan.' beliau tinggal di '. $alamat.' umurnya '.$umur.' dengan berat '.$berat;
echo "<hr>";
echo "halo pak $nama2 bekerja sebagai $pekerjaan beliau tinggal di $alamat umurnya $umur denganberat $berat";
echo "<hr>";
//variabel sistem
echo $_SERVER['SERVER_ADMIN'];
echo $_SERVER['SERVER_PORT'];
echo $_SERVER['DOCUMENT_ROOT'];
//$_GET & $_post

//variabel konstanta
//guna:untuk memanggil variabel konstanta
define('PHI',3.14);//PHI DIAMETER 3,14
define('PELAJARAN','laravel');
define('DBSERVER','localhost');

//cetak:
//soal cetak pelajaran, dbserver dan phi
echo 'matpel:' .PELAJARAN.  '<br>';
echo "<hr>";

//tipe data
$itungstring='belajar';
var_dump($itungstring);
echo"<hr>";

$angka=12177; //int
$angka2=12.177; //float
var_dump($angka);
var_dump($angka2);
echo "<hr>";

$str='Pak Candra Sedang Belajar PhP<hr>';//teks asli
echo "$str";

//koversi huruf $str menjadi kapital
$besar=strtoupper($str);
$kecil=strtolower($str);
echo "$besar";
echo "$kecil";

echo"<h3>Operator Aritmatika</h3>";
$a=10;
$b=4;
echo $a+$b.'<br>';
echo $a-$b.'<br>';
echo $a*$b.'<br>';
echo $a/$b.'<br>';


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <title>Document</title>
</head>
<body>
    <br>
    <h2>sisipkan php ke html</h2>
    <?php echo "ini cara pertama adalah isi dari php";?>
    <?= "ini cara kedua dari php";?>
</body>
</html>
