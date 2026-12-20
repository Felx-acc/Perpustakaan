<?php
require_once "../koneksi.php";
$id      = trim($_POST['id_petugas'] ?? '');
$nama    = trim($_POST['nama_petugas'] ?? '');
$contact = trim($_POST['contact_petugas'] ?? '');

$res = pg_query_params(
    $conn,
    "UPDATE public.petugas SET nama_petugas = $1, contact_petugas = $2 WHERE id_petugas = $3",
    [$nama, $contact, $id]
);
if (!$res) {
    die("Gagal memperbarui petugas: " . pg_last_error($conn));
}
header("Location: tampilpetugas.php");
exit;
?>
