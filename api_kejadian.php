<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$host = getenv('PAMOR_DB_HOST') ?: '127.0.0.1';
$username = getenv('PAMOR_DB_USER') ?: 'root';
$password = getenv('PAMOR_DB_PASSWORD');
if ($password === false) {
    $password = '';
}

try {
    $database = new PDO(
        'mysql:host=' . $host . ';dbname=pgw*;charset=utf8mb4',
        $username,
        $password,
        array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)
    );

    $query = $database->query(
        'SELECT id, identitas, tanggal, kapanewon, kalurahan, lokasi, jenis_tercatat, ' .
        'keterangan_tipe, lat, lon, prioritas_verifikasi, layak_sebagai_kejadian_lereng ' .
        'FROM titik_pamor_cek ' .
        'WHERE lat IS NOT NULL AND lon IS NOT NULL ' .
        'AND lat BETWEEN -90 AND 90 AND lon BETWEEN -180 AND 180 ' .
        'ORDER BY tanggal DESC, id DESC'
    );

    echo json_encode(
        array('data' => $query->fetchAll(PDO::FETCH_ASSOC)),
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );
} catch (PDOException $error) {
    error_log('Gagal mengambil data titik_pamor_cek: ' . $error->getMessage());
    http_response_code(500);
    echo json_encode(
        array('error' => 'Gagal mengambil data kejadian dari database lokal.'),
        JSON_UNESCAPED_UNICODE
    );
}
