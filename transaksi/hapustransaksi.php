<?php
require_once "../koneksi.php";
$id = trim($_GET['id'] ?? '');
$res = pg_query_params($conn, "DELETE FROM public.peminjaman WHERE id_pinjam = $1", [$id]);
if (!$res) {
    die("Gagal menghapus transaksi: " . pg_last_error($conn));
}
header("Location: tampiltransaksi.php");
exit;
?>
