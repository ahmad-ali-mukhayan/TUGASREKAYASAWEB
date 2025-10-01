<?php
$mahasiswa = array(
    "nama" => "Ali",
    "umur" => 21,
    "jurusan" => "Teknik Informatika"
);


$json_mahasiswa = json_encode($mahasiswa);

echo "Hasil JSON: " . $json_mahasiswa;
?>
