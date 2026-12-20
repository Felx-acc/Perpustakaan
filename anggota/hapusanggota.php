<?php
require_once "../koneksi.php";
$id = trim($_GET['id'] ?? '');
$res = pg_query_params($conn, "DELETE FROM public.anggota WHERE id_anggota = $1", [$id]);
if (!$res) {
    die("Gagal menghapus anggota (mungkin masih memiliki transaksi/denda): " . pg_last_error($conn));
}
header("Location: tampilanggota.php");
exit;
?>
