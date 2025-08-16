<?php
$koneksi = new mysqli("localhost", "root", "", "spk-moora");

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
?>
