<?php
require_once "../koneksi.php";
$anggota = pg_query($conn, "SELECT id_anggota, nama_anggota FROM public.anggota ORDER BY id_anggota ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Tambah Denda</title></head>
<body>
    <h2>Tambah Denda</h2>
    <form action="simpandenda.php" method="post">
        <p>ID Denda (format D001): <br><input type="text" name="id_denda" required pattern="D[0-9]{3}"></p>
        <p>Anggota: <br>
            <select name="id_anggota" required>
                <?php while ($a = pg_fetch_assoc($anggota)): ?>
                    <option value="<?= htmlspecialchars(trim($a['id_anggota'])) ?>"><?= htmlspecialchars(trim($a['id_anggota']) . ' - ' . $a['nama_anggota']) ?></option>
                <?php endwhile; ?>
            </select>
        </p>
        <p>Tanggal (kosongkan untuk hari ini): <br><input type="date" name="tanggal"></p>
        <p>Nominal (Rp): <br><input type="number" name="nominal" required min="0"></p>
        <p><button type="submit">Simpan</button> <a href="tampildenda.php">Batal</a></p>
    </form>
</body>
</html>
