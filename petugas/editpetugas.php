<?php
require_once "../koneksi.php";
$id = trim($_GET['id'] ?? '');
$res = pg_query_params($conn, "SELECT * FROM public.petugas WHERE id_petugas = $1", [$id]);
$row = pg_fetch_assoc($res);
if (!$row) {
    die("Petugas tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Edit Petugas</title></head>
<body>
    <h2>Edit Petugas</h2>
    <form action="editpetugas2.php" method="post">
        <input type="hidden" name="id_petugas" value="<?= htmlspecialchars(trim($row['id_petugas'])) ?>">
        <p>ID Petugas: <b><?= htmlspecialchars(trim($row['id_petugas'])) ?></b></p>
        <p>Nama Petugas: <br><input type="text" name="nama_petugas" required maxlength="50" value="<?= htmlspecialchars($row['nama_petugas']) ?>"></p>
        <p>Kontak Petugas: <br><input type="text" name="contact_petugas" required maxlength="13" value="<?= htmlspecialchars($row['contact_petugas']) ?>"></p>
        <p><button type="submit">Update</button> <a href="tampilpetugas.php">Batal</a></p>
    </form>
</body>
</html>
