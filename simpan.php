<?php
include 'koneksi.php';

$nim   = $_POST['nim'];
$nama  = $_POST['nama'];
$prodi = $_POST['prodi'];
$email = $_POST['email'];

$query = "INSERT INTO mahasiswa (nim, nama, prodi, email) VALUES ('$nim','$nama','$prodi','$email')";
if (mysqli_query($koneksi, $query)) {
    header("Location: index.php");
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>