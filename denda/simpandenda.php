<?php
require_once "../koneksi.php";

$id_denda   = trim($_POST['id_denda'] ?? '');
$id_anggota = trim($_POST['id_anggota'] ?? '');
$tanggal    = trim($_POST['tanggal'] ?? '');
$nominal    = (int)($_POST['nominal'] ?? 0);

if ($tanggal !== '') {
    $res = pg_query_params(
        $conn,
        "INSERT INTO public.denda (id_denda, id_anggota, tanggal, nominal) VALUES ($1, $2, $3, $4)",
        [$id_denda, $id_anggota, $tanggal, $nominal]
    );
} else {
    $res = pg_query_params(
        $conn,
        "INSERT INTO public.denda (id_denda, id_anggota, nominal) VALUES ($1, $2, $3)",
        [$id_denda, $id_anggota, $nominal]
    );
}

if (!$res) {
    die("Gagal menyimpan denda: " . pg_last_error($conn));
}

header("Location: tampildenda.php");
exit;
?>
