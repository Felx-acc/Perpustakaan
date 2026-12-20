<?php
require_once "../koneksi.php";

$id      = trim($_POST['id_anggota'] ?? '');
$nama    = trim($_POST['nama_anggota'] ?? '');
$contact = trim($_POST['contact_anggota'] ?? '');

$res = pg_query_params(
    $conn,
    "UPDATE public.anggota SET nama_anggota = $1, contact_anggota = $2 WHERE id_anggota = $3",
    [$nama, $contact, $id]
);

if (!$res) {
    die("Gagal memperbarui anggota: " . pg_last_error($conn));
}

header("Location: tampilanggota.php");
exit;
?>
