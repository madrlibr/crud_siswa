<?php
include 'config.php';

$sql = "SELECT * FROM siswa";
$stmt = $conn->query($sql);
$siswa = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($siswa as $s) {
    echo $s['nama'] . " - " . $s['kelas'] . "<br>";
}
?>