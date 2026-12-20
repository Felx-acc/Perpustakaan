<?php
require_once "../koneksi.php";
$id      = trim($_POST['id_petugas'] ?? '');
$nama    = trim($_POST['nama_petugas'] ?? '');
$contact = trim($_POST['contact_petugas'] ?? '');

$res = pg_query_params(
    $conn,
    "INSERT INTO public.petugas (id_petugas, nama_petugas, contact_petugas) VALUES ($1, $2, $3)",
    [$id, $nama, $contact]
);
if (!$res) {
    die("Gagal menyimpan petugas: " . pg_last_error($conn));
}
header("Location: tampilpetugas.php");
exit;
?>
