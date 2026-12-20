<?php
require_once "../koneksi.php";
$id = trim($_GET['id'] ?? '');
$res = pg_query_params($conn, "DELETE FROM public.kategoribuku WHERE id_kategori = $1", [$id]);
if (!$res) {
    die("Gagal menghapus kategori (mungkin masih digunakan oleh data buku): " . pg_last_error($conn));
}
header("Location: tampilkategori.php");
exit;
?>
