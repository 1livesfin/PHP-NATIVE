<?php
include "koneksi.php";

$nama    = $_POST['nama'];
$sekolah = $_POST['sekolah'];
$jenjang = $_POST['jenjang'];
$kelas   = $_POST['kelas'];
$email   = $_POST['email'];
$no_hp   = $_POST['no_hp'];

$sql = "INSERT INTO peserta (nama, sekolah, jenjang, kelas, email, no_hp)
        VALUES ('$nama','$sekolah','$jenjang','$kelas','$email','$no_hp')";

if (mysqli_query($conn, $sql)) {
    echo "Pendaftaran berhasil! <a href='daftar_peserta.php'>Lihat Peserta</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>