<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Library System</title>
    <style>
        body {font-family: Arial, sans-serif;margin: 0;background: #f6f8fa;color: #222;display: flex;justify-content: center;align-items: center;min-height: 100vh;}
        .card {background: #fff;padding: 24px;border-radius: 8px;width: 100%;max-width: 600px;box-shadow: 0 2px 6px rgba(0,0,0,0.08); text-align: center;}
        h1 { margin-top: 0; font-size: 22px; }
        ul { list-style: none; padding: 0; }
        li { margin: 10px 0; }
        a { text-decoration: none; color: #0969da; font-weight: bold; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Library System</h1>
        <p>Pilih modul pengelolaan perpustakaan:</p>
        <ul>
            <li><a href="anggota/tampilanggota.php">Data Anggota</a></li>
            <li><a href="kategori/tampilkategori.php">Data Kategori Buku</a></li>
            <li><a href="buku/tampilbuku.php">Data Buku</a></li>
            <li><a href="petugas/tampilpetugas.php">Data Petugas</a></li>
            <li><a href="transaksi/tampiltransaksi.php">Data Transaksi Peminjaman</a></li>
            <li><a href="denda/tampildenda.php">Data Denda</a></li>
            <li><a href="laporan/laporankompleks.php">Laporan Rekap</a></li>
        </ul>
    </div>
</body>
</html>
