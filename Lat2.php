<!DOCTYPE html>
<html lang="en">
<head>
    <title>FORM INPUT KTP</title>
</head>
<body>
    <form action="" method="get">
        Masukkan Umur:
        <input type="number" name="umur">
        <input type="submit" name="proses" value="proses">
</form>
<?php
if(isset($_GET['proses'])){
    $umur = $_get['umur'];

if ($umur >=50){echo("Anda mendapat KTP Lansia");}
else if ($umur >=40 && $umur<=49){("Anda dapat ktp pralansia");}
else if ($umur >=30 && $umur<=39){("Anda dapat ktp Dewasa");}
else if ($umur >=20 && $umur<=29){("Anda dapat ktp Remaja");}
else if ($umur >=10 && $umur<=19){("Anda dapat ktp Anak");}
else ("Selain itu tidak dapat");
}
?>
</body>
</html>



<?php
//SWITCASE
$baju='m'; //Nilai yang di input
$baju=strtolower($baju);
switch ($baju){
    case "l":
    echo "Large";
    break;
    case "m":
    echo "Medium";
    break;
    default:
    echo "Small";}

echo "<hr>";

$nilai=80; //nilai yg kita input
switch($nilai){
    case $nilai <=70:
        echo "$nilai:Nilai Cukup";
        break;
    case $nilai <=80:
        echo "$nilai:Nilai Memuaskan";
        break;
    case $nilai <=100:
        echo "$nilai:Nilai Sangat Memuaskan";
        break;
    default:
    echo "Nihil";
}
    
echo"<hr>";

//ternary operator yang hanya memiliki 3 expression
//jika nilai >5 maka baik, selain itu buruk

//fungsi if
$nl=10; //input nilai
if($nl){echo "baik";}
else{echo "buruk";}

echo"<hr>";

//fungsi ternary
$nlk=4; //input nilai
echo $nlk>5 ? "baik" : "buruk";
?>