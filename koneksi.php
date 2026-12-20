<?php
$host = "localhost";
$port = "5432";
$dbname = "Perpustakaan";
$user = "postgres";
$password = "Isi_password_postgresql";

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$conn) {
    die("Koneksi ke PostgreSQL gagal: " . pg_last_error());
}