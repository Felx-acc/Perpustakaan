<?php
require_once "../koneksi.php";
$id   = trim($_POST['id_kategori'] ?? '');
$nama = trim($_POST['kategori_buku'] ?? '');

$res = pg_query_params(
    $conn,
    "INSERT INTO public.kategoribuku (id_kategori, kategori_buku) VALUES ($1, $2)",
    [$id, $nama]
);
if (!$res) {
    die("Gagal menyimpan kategori: " . pg_last_error($conn));
}
header("Location: tampilkategori.php");
exit;
?>
