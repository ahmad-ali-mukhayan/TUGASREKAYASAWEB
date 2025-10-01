<?php
$json_data = '{"nama":"Budi","umur":22,"jurusan":"Sistem Informasi"}';

$obj = json_decode($json_data);
echo "Akses sebagai Object:<br>";
echo "Nama: " . $obj->nama . "<br>";
echo "Umur: " . $obj->umur . "<br>";
echo "Jurusan: " . $obj->jurusan . "<br><br>";

$arr = json_decode($json_data, true);
echo "Akses sebagai Array:<br>";
echo "Nama: " . $arr["nama"] . "<br>";
echo "Umur: " . $arr["umur"] . "<br>";
echo "Jurusan: " . $arr["jurusan"] . "<br>";
?>