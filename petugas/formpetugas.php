<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Tambah Petugas</title></head>
<body>
    <h2>Tambah Petugas</h2>
    <form action="simpanpetugas.php" method="post">
        <p>ID Petugas (format PT001): <br><input type="text" name="id_petugas" required pattern="PT[0-9]{3}"></p>
        <p>Nama Petugas: <br><input type="text" name="nama_petugas" required maxlength="50"></p>
        <p>Kontak Petugas: <br><input type="text" name="contact_petugas" required maxlength="13"></p>
        <p><button type="submit">Simpan</button> <a href="tampilpetugas.php">Batal</a></p>
    </form>
</body>
</html>
