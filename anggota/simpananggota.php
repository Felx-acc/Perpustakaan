<?php
require_once "../koneksi.php";

$id      = trim($_POST['id_anggota'] ?? '');
$nama    = trim($_POST['nama_anggota'] ?? '');
$contact = trim($_POST['contact_anggota'] ?? '');

$res = pg_query_params(
    $conn,
    "INSERT INTO public.anggota (id_anggota, nama_anggota, contact_anggota) VALUES ($1, $2, $3)",
    [$id, $nama, $contact]
);

if (!$res) {
    die("Gagal menyimpan anggota: " . pg_last_error($conn));
}

header("Location: tampilanggota.php");
exit;
?>
