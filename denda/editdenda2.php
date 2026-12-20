<?php
require_once "../koneksi.php";

$id_denda   = trim($_POST['id_denda'] ?? '');
$id_anggota = trim($_POST['id_anggota'] ?? '');
$tanggal    = trim($_POST['tanggal'] ?? '');
$nominal    = (int)($_POST['nominal'] ?? 0);

$res = pg_query_params(
    $conn,
    "UPDATE public.denda SET id_anggota = $1, tanggal = $2, nominal = $3 WHERE id_denda = $4",
    [$id_anggota, $tanggal, $nominal, $id_denda]
);

if (!$res) {
    die("Gagal memperbarui denda: " . pg_last_error($conn));
}

header("Location: tampildenda.php");
exit;
?>
