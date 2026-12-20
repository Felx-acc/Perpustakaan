<?php
require_once "../koneksi.php";

$id_pinjam   = trim($_POST['id_pinjam'] ?? '');
$id_anggota  = trim($_POST['id_anggota'] ?? '');
$id_buku     = trim($_POST['id_buku'] ?? '');
$id_petugas  = trim($_POST['id_petugas'] ?? '');
$tgl_pinjam  = trim($_POST['tgl_pinjam'] ?? '');
$tgl_kembali = trim($_POST['tgl_kembali'] ?? '');
$jumlah      = (int)($_POST['jumlah'] ?? 0);

$res = pg_query_params(
    $conn,
    "UPDATE public.peminjaman
     SET id_anggota = $1, id_buku = $2, id_petugas = $3, tgl_pinjam = $4, tgl_kembali = $5, jumlah = $6
     WHERE id_pinjam = $7",
    [$id_anggota, $id_buku, $id_petugas, $tgl_pinjam, $tgl_kembali, $jumlah, $id_pinjam]
);

if (!$res) {
    die("Gagal memperbarui transaksi: " . pg_last_error($conn));
}

header("Location: tampiltransaksi.php");
exit;
?>
