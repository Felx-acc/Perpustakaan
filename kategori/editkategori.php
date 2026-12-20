<?php
require_once "../koneksi.php";
$id = trim($_GET['id'] ?? '');
$res = pg_query_params($conn, "SELECT * FROM public.kategoribuku WHERE id_kategori = $1", [$id]);
$row = pg_fetch_assoc($res);
if (!$row) {
    die("Kategori tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Edit Kategori Buku</title></head>
<body>
    <h2>Edit Kategori Buku</h2>
    <form action="editkategori2.php" method="post">
        <input type="hidden" name="id_kategori" value="<?= htmlspecialchars(trim($row['id_kategori'])) ?>">
        <p>ID Kategori: <b><?= htmlspecialchars(trim($row['id_kategori'])) ?></b></p>
        <p>Nama Kategori: <br><input type="text" name="kategori_buku" required maxlength="50" value="<?= htmlspecialchars($row['kategori_buku']) ?>"></p>
        <p><button type="submit">Update</button> <a href="tampilkategori.php">Batal</a></p>
    </form>
</body>
</html>
