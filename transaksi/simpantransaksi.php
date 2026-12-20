<?php
require_once "../koneksi.php";

$id_pinjam   = trim($_POST['id_pinjam'] ?? '');
$id_anggota  = trim($_POST['id_anggota'] ?? '');
$id_buku     = trim($_POST['id_buku'] ?? '');
$id_petugas  = trim($_POST['id_petugas'] ?? '');
$tgl_pinjam  = trim($_POST['tgl_pinjam'] ?? '');
$tgl_kembali = trim($_POST['tgl_kembali'] ?? '');
$jumlah      = (int)($_POST['jumlah'] ?? 0);

if ($jumlah <= 0) {
    die("Jumlah buku harus lebih dari 0.");
}

pg_query($conn, "BEGIN");

$resBuku = pg_query_params($conn, "SELECT stok FROM public.buku WHERE id_buku = $1 FOR UPDATE", [$id_buku]);
if (!$resBuku || pg_num_rows($resBuku) === 0) {
    pg_query($conn, "ROLLBACK");
    die("Buku tidak ditemukan.");
}

$stokTersedia = (int)pg_fetch_result($resBuku, 0, 'stok');
if ($stokTersedia < $jumlah) {
    pg_query($conn, "ROLLBACK");
    die("Stok buku tidak mencukupi (tersedia: $stokTersedia).");
}

if ($tgl_pinjam !== '' && $tgl_kembali !== '') {
    $insert = pg_query_params(
        $conn,
        "INSERT INTO public.peminjaman (id_pinjam, id_anggota, id_buku, id_petugas, tgl_pinjam, tgl_kembali, jumlah)
         VALUES ($1, $2, $3, $4, $5, $6, $7)",
        [$id_pinjam, $id_anggota, $id_buku, $id_petugas, $tgl_pinjam, $tgl_kembali, $jumlah]
    );
} else {
    $insert = pg_query_params(
        $conn,
        "INSERT INTO public.peminjaman (id_pinjam, id_anggota, id_buku, id_petugas, jumlah)
         VALUES ($1, $2, $3, $4, $5)",
        [$id_pinjam, $id_anggota, $id_buku, $id_petugas, $jumlah]
    );
}

if (!$insert) {
    pg_query($conn, "ROLLBACK");
    die("Gagal menyimpan transaksi: " . pg_last_error($conn));
}

$updateStok = pg_query_params($conn, "UPDATE public.buku SET stok = stok - $1 WHERE id_buku = $2", [$jumlah, $id_buku]);
if (!$updateStok) {
    pg_query($conn, "ROLLBACK");
    die("Gagal memperbarui stok buku: " . pg_last_error($conn));
}

pg_query($conn, "COMMIT");
header("Location: tampiltransaksi.php");
exit;
?>
