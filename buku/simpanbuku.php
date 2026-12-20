<?php
require_once "../koneksi.php";

$id_buku     = trim($_POST['id_buku'] ?? '');
$judul       = trim($_POST['judul'] ?? '');
$id_kategori = trim($_POST['id_kategori'] ?? '');
$tahun       = ($_POST['tahun_terbit'] ?? '') !== '' ? (int)$_POST['tahun_terbit'] : null;
$stok        = (int)($_POST['stok'] ?? 0);

$res = pg_query_params(
    $conn,
    "INSERT INTO public.buku (id_buku, judul, id_kategori, tahun_terbit, stok) VALUES ($1, $2, $3, $4, $5)",
    [$id_buku, $judul, $id_kategori, $tahun, $stok]
);

if (!$res) {
    die("Gagal menyimpan buku: " . pg_last_error($conn));
}

header("Location: tampilbuku.php");
exit;
?>
