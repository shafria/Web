<?php
include 'koneksi.php';

$nim = $_GET['nim'];
$query = "DELETE FROM mahasiswa WHERE nim='$nim'";

if (mysqli_query($koneksi, $query)) {
    header("Location: index.php");
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>