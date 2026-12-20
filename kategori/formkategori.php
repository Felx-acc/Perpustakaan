<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Tambah Kategori Buku</title></head>
<body>
    <h2>Tambah Kategori Buku</h2>
    <form action="simpankategori.php" method="post">
        <p>ID Kategori (format KB001): <br><input type="text" name="id_kategori" required pattern="KB[0-9]{3}"></p>
        <p>Nama Kategori: <br><input type="text" name="kategori_buku" required maxlength="50"></p>
        <p><button type="submit">Simpan</button> <a href="tampilkategori.php">Batal</a></p>
    </form>
</body>
</html>
