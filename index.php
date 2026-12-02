<?php
$host = getenv('MYSQLHOST');
$user = getenv('MYSQLUSER');
$pass = getenv('MYSQLPASSWORD');
$db   = getenv('MYSQLDATABASE');
$port = (int)(getenv('MYSQLPORT') ?: 3306);

$conn = new mysqli($host, $user, $pass, $db, $port);
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

$conn->query("CREATE TABLE IF NOT EXISTS mahasiswa (
    nama VARCHAR(100) NOT NULL,
    nim VARCHAR(20) PRIMARY KEY,
    prodi VARCHAR(50) NOT NULL,
    fakultas VARCHAR(80) NOT NULL,
    email VARCHAR(100)
)");

$conn->query("INSERT IGNORE INTO mahasiswa (nama, nim, prodi, fakultas, email)
    VALUES ('Iswandi', '23111120', 'Teknik Sipil', 'Sains dan Teknologi', 'email-asli-anda@gmail.com')");

$result = $conn->query("SELECT nama, nim, prodi, fakultas, email FROM mahasiswa");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa - PaaS</title>
</head>
<body>
    <h2>Data Mahasiswa</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>Nama</th>
            <th>NIM</th>
            <th>Prodi</th>
            <th>Fakultas</th>
            <th>Email</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['nim']) ?></td>
            <td><?= htmlspecialchars($row['prodi']) ?></td>
            <td><?= htmlspecialchars($row['fakultas']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
