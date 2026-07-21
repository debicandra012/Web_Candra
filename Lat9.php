<?php
//array:sekumpulan data
//untuk mencetak array memerlukan "foreach"

//1. ARRAY NUMERIK
$ar_buah = ['Pepaya','Durian','Salak','Anggur','Jeruk'];

//cetak indeks
echo $ar_buah[2];
echo"<hr>";
$jumlah = count($ar_buah);
echo $jumlah;
echo"<hr>";
foreach($ar_buah as $cetak){echo"$cetak<br>";}
echo"<hr>";

//2. ARRAY ASSOSIATIF
$ar_hewan = [10=>'Sapi','Kambing','Ayam','bebek'];
//cetak indeks
echo $ar_hewan[11];
echo"<hr>";
foreach($ar_hewan as $id =>$isi){echo"$id $isi<br>";}
echo"<hr>";

//3. ARRAY MULTIDIMENSI (ARRAY DALAM ARRAY)
$a1=['Nama'=>'Budi', 'Alamat'=>'Depok', 'Telp'=>'12345', 'Status'=>'Jomblo'];
$a2=['Nama'=>'Dono', 'Alamat'=>'Bogor', 'Telp'=>'23456', 'Status'=>'Kawin'];
$a3=['Nama'=>'Tini', 'Alamat'=>'Jakarta', 'Telp'=>'54321', 'Status'=>'Lajang'];
$ar_siswa = [$a1,$a2,$a3];
//deklarasikan nama2 judul pada tabel header menggunakan looping array
$ar_judul=['No','Nama','Alamat', 'Telp', 'Status'];
?>
<h3>Daftar Tabel Siswa</h3>
<table border="1" width="50%" cellpadding="2" cellspacing="0" >
<thead>
<tr>
<?php
foreach($ar_judul as $judul){
?>
<th bgcolor="yellow"><?=$judul?></th>
<?php
}?>
</tr>
</thead>
<tbody>
<?php
$no=1; //looping nomor
foreach($ar_siswa as $siswa){
?>
<tr>
<td><?= $no?></td>
<td><?= $siswa['Nama'] ?></td>
<td><?= $siswa['Alamat'] ?></td>
<td><?= $siswa['Telp'] ?></td>
<td><?= $siswa['Status'] ?></td>
</tr>
<?php
$no++; //looping nomor
}
echo"<hr>";


$nilai=['wilar'=>90, 'edi'=>80, 'pras'=>70, 'tio'=>50];
$ar_judul=['No','Nama','Nilai','Keterangan'];
//fungsi agregat di array
$total = array_sum($nilai); //total nilai
$min = min($nilai); //nilai terendah
$max = max($nilai); //nilai tertinggi
$jml = count($nilai); //banyak data
$rata = $total / $jml; //rata2
$keterangan=[
'total nilai'=>$total,
'terendah'=>$min,
'tertinggi'=>$max,
'rata-rata'=>$rata,
'banyak peserta'=>$jml
];
?>




?>
Bulan:
<select name='bln'>
    <option value="">Bulan</option>
<?php
$bln=['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober'];
foreach($bln as $id => $isi){echo"<option value='$id'>$isi</option>";}
?>
</select>    