
<?php
include '../koneksi.php';
$koneksi->query("DELETE FROM pegawai WHERE idpegawai='$_GET[id]'");
echo "<script>alert('Data Berhasil Di Hapus');</script>";
echo "<script> location ='index.php?halaman=nonasndaftar';</script>"; ?>