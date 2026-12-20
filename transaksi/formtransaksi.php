<?php
require_once "../koneksi.php";
$anggota = pg_query($conn, "SELECT id_anggota, nama_anggota FROM public.anggota ORDER BY id_anggota ASC");
$buku    = pg_query($conn, "SELECT id_buku, judul, stok FROM public.buku ORDER BY id_buku ASC");
$petugas = pg_query($conn, "SELECT id_petugas, nama_petugas FROM public.petugas ORDER BY id_petugas ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Tambah Transaksi</title></head>
<body>
    <h2>Tambah Transaksi Peminjaman</h2>
    <form action="simpantransaksi.php" method="post">
        <p>ID Pinjam (format P001): <br><input type="text" name="id_pinjam" required pattern="P[0-9]{3}"></p>
        <p>Anggota: <br>
            <select name="id_anggota" required>
                <?php while ($a = pg_fetch_assoc($anggota)): ?>
                    <option value="<?= htmlspecialchars(trim($a['id_anggota'])) ?>"><?= htmlspecialchars(trim($a['id_anggota']) . ' - ' . $a['nama_anggota']) ?></option>
                <?php endwhile; ?>
            </select>
        </p>
        <p>Buku: <br>
            <select name="id_buku" required>
                <?php while ($b = pg_fetch_assoc($buku)): ?>
                    <option value="<?= htmlspecialchars(trim($b['id_buku'])) ?>"><?= htmlspecialchars(trim($b['id_buku']) . ' - ' . $b['judul'] . ' (Stok: ' . $b['stok'] . ')') ?></option>
                <?php endwhile; ?>
            </select>
        </p>
        <p>Petugas: <br>
            <select name="id_petugas" required>
                <?php while ($pt = pg_fetch_assoc($petugas)): ?>
                    <option value="<?= htmlspecialchars(trim($pt['id_petugas'])) ?>"><?= htmlspecialchars(trim($pt['id_petugas']) . ' - ' . $pt['nama_petugas']) ?></option>
                <?php endwhile; ?>
            </select>
        </p>
        <p>Tanggal Pinjam (kosongkan untuk hari ini): <br><input type="date" name="tgl_pinjam"></p>
        <p>Tanggal Kembali (kosongkan untuk +3 hari): <br><input type="date" name="tgl_kembali"></p>
        <p>Jumlah: <br><input type="number" name="jumlah" required min="1" value="1"></p>
        <p><button type="submit">Simpan</button> <a href="tampiltransaksi.php">Batal</a></p>
    </form>
</body>
</html>
