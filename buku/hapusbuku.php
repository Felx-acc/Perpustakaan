<?php
require_once "../koneksi.php";
$id = trim($_GET['id'] ?? '');
$res = pg_query_params($conn, "DELETE FROM public.buku WHERE id_buku = $1", [$id]);
if (!$res) {
    die("Gagal menghapus buku (mungkin sedang direferensikan oleh transaksi): " . pg_last_error($conn));
}
header("Location: tampilbuku.php");
exit;
?>
