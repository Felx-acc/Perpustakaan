<?php
require_once "../koneksi.php";
$id = trim($_GET['id'] ?? '');
$res = pg_query_params($conn, "SELECT * FROM public.anggota WHERE id_anggota = $1", [$id]);
$row = pg_fetch_assoc($res);
if (!$row) {
    die("Anggota tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Edit Anggota</title></head>
<body>
    <h2>Edit Anggota</h2>
    <form action="editanggota2.php" method="post">
        <input type="hidden" name="id_anggota" value="<?= htmlspecialchars(trim($row['id_anggota'])) ?>">
        <p>ID Anggota: <b><?= htmlspecialchars(trim($row['id_anggota'])) ?></b></p>
        <p>Nama Anggota: <br><input type="text" name="nama_anggota" required maxlength="50" value="<?= htmlspecialchars($row['nama_anggota']) ?>"></p>
        <p>Kontak Anggota: <br><input type="text" name="contact_anggota" required maxlength="13" value="<?= htmlspecialchars($row['contact_anggota']) ?>"></p>
        <p><button type="submit">Update</button> <a href="tampilanggota.php">Batal</a></p>
    </form>
</body>
</html>
