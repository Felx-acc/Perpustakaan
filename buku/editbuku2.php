<?php
require_once "../koneksi.php";

$id_buku     = trim($_POST['id_buku'] ?? '');
$judul       = trim($_POST['judul'] ?? '');
$id_kategori = trim($_POST['id_kategori'] ?? '');
$tahun       = ($_POST['tahun_terbit'] ?? '') !== '' ? (int)$_POST['tahun_terbit'] : null;
$stok        = (int)($_POST['stok'] ?? 0);

$res = pg_query_params(
    $conn,
    "UPDATE public.buku SET judul = $1, id_kategori = $2, tahun_terbit = $3, stok = $4 WHERE id_buku = $5",
    [$judul, $id_kategori, $tahun, $stok, $id_buku]
);

if (!$res) {
    die("Gagal memperbarui buku: " . pg_last_error($conn));
}

header("Location: tampilbuku.php");
exit;
?>
