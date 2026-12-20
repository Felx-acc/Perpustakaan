<?php
require_once "../koneksi.php";
$id = trim($_GET['id'] ?? '');
$res = pg_query_params($conn, "DELETE FROM public.petugas WHERE id_petugas = $1", [$id]);
if (!$res) {
    die("Gagal menghapus petugas (mungkin masih melayani transaksi): " . pg_last_error($conn));
}
header("Location: tampilpetugas.php");
exit;
?>
