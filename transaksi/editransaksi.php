<?php
require_once "../koneksi.php";
$id = trim($_GET['id'] ?? '');
$res = pg_query_params($conn, "SELECT * FROM public.peminjaman WHERE id_pinjam = $1", [$id]);
$row = pg_fetch_assoc($res);
if (!$row) {
    die("Transaksi tidak ditemukan.");
}
$anggota = pg_query($conn, "SELECT id_anggota, nama_anggota FROM public.anggota ORDER BY id_anggota ASC");
$buku    = pg_query($conn, "SELECT id_buku, judul FROM public.buku ORDER BY id_buku ASC");
$petugas = pg_query($conn, "SELECT id_petugas, nama_petugas FROM public.petugas ORDER BY id_petugas ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Edit Transaksi</title></head>
<body>
    <h2>Edit Transaksi Peminjaman</h2>
    <form action="editransaksi2.php" method="post">
        <input type="hidden" name="id_pinjam" value="<?= htmlspecialchars(trim($row['id_pinjam'])) ?>">
        <p>ID Pinjam: <b><?= htmlspecialchars(trim($row['id_pinjam'])) ?></b></p>
        <p>Anggota: <br>
            <select name="id_anggota" required>
                <?php while ($a = pg_fetch_assoc($anggota)): ?>
                    <option value="<?= htmlspecialchars(trim($a['id_anggota'])) ?>" <?= trim($a['id_anggota']) === trim($row['id_anggota']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($a['nama_anggota']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </p>
        <p>Buku: <br>
            <select name="id_buku" required>
                <?php while ($b = pg_fetch_assoc($buku)): ?>
                    <option value="<?= htmlspecialchars(trim($b['id_buku'])) ?>" <?= trim($b['id_buku']) === trim($row['id_buku']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($b['judul']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </p>
        <p>Petugas: <br>
            <select name="id_petugas" required>
                <?php while ($pt = pg_fetch_assoc($petugas)): ?>
                    <option value="<?= htmlspecialchars(trim($pt['id_petugas'])) ?>" <?= trim($pt['id_petugas']) === trim($row['id_petugas']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($pt['nama_petugas']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </p>
        <p>Tanggal Pinjam: <br><input type="date" name="tgl_pinjam" required value="<?= htmlspecialchars($row['tgl_pinjam']) ?>"></p>
        <p>Tanggal Kembali: <br><input type="date" name="tgl_kembali" required value="<?= htmlspecialchars($row['tgl_kembali']) ?>"></p>
        <p>Jumlah: <br><input type="number" name="jumlah" required min="1" value="<?= htmlspecialchars($row['jumlah']) ?>"></p>
        <p><button type="submit">Update</button> <a href="tampiltransaksi.php">Batal</a></p>
    </form>
</body>
</html>
