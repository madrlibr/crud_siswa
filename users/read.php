<?php
include 'config.php';

$sql = "SELECT * FROM users";
$stmt = $conn->query($sql);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($users as $user) {
    echo $user['nama'] . " - " . $user['email'] . "<br>";
}
?>