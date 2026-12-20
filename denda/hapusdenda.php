<?php
require_once "../koneksi.php";
$id = trim($_GET['id'] ?? '');
$res = pg_query_params($conn, "DELETE FROM public.denda WHERE id_denda = $1", [$id]);
if (!$res) {
    die("Gagal menghapus denda: " . pg_last_error($conn));
}
header("Location: tampildenda.php");
exit;
?>
