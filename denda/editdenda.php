<?php
require_once "../koneksi.php";
$id = trim($_GET['id'] ?? '');
$res = pg_query_params($conn, "SELECT * FROM public.denda WHERE id_denda = $1", [$id]);
$row = pg_fetch_assoc($res);
if (!$row) {
    die("Data denda tidak ditemukan.");
}
$anggota = pg_query($conn, "SELECT id_anggota, nama_anggota FROM public.anggota ORDER BY id_anggota ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Edit Denda</title></head>
<body>
    <h2>Edit Denda</h2>
    <form action="editdenda2.php" method="post">
        <input type="hidden" name="id_denda" value="<?= htmlspecialchars(trim($row['id_denda'])) ?>">
        <p>ID Denda: <b><?= htmlspecialchars(trim($row['id_denda'])) ?></b></p>
        <p>Anggota: <br>
            <select name="id_anggota" required>
                <?php while ($a = pg_fetch_assoc($anggota)): ?>
                    <option value="<?= htmlspecialchars(trim($a['id_anggota'])) ?>" <?= trim($a['id_anggota']) === trim($row['id_anggota']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($a['nama_anggota']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </p>
        <p>Tanggal: <br><input type="date" name="tanggal" required value="<?= htmlspecialchars($row['tanggal']) ?>"></p>
        <p>Nominal (Rp): <br><input type="number" name="nominal" required min="0" value="<?= htmlspecialchars($row['nominal']) ?>"></p>
        <p><button type="submit">Update</button> <a href="tampildenda.php">Batal</a></p>
    </form>
</body>
</html>
