<?php
require_once "../koneksi.php";
$id   = trim($_POST['id_kategori'] ?? '');
$nama = trim($_POST['kategori_buku'] ?? '');

$res = pg_query_params(
    $conn,
    "UPDATE public.kategoribuku SET kategori_buku = $1 WHERE id_kategori = $2",
    [$nama, $id]
);
if (!$res) {
    die("Gagal memperbarui kategori: " . pg_last_error($conn));
}
header("Location: tampilkategori.php");
exit;
?>
