<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Tambah Anggota</title></head>
<body>
    <h2>Tambah Anggota</h2>
    <form action="simpananggota.php" method="post">
        <p>ID Anggota (format A001): <br><input type="text" name="id_anggota" required pattern="A[0-9]{3}"></p>
        <p>Nama Anggota: <br><input type="text" name="nama_anggota" required maxlength="50"></p>
        <p>Kontak Anggota: <br><input type="text" name="contact_anggota" required maxlength="13"></p>
        <p><button type="submit">Simpan</button> <a href="tampilanggota.php">Batal</a></p>
    </form>
</body>
</html>

