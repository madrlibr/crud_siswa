<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];

    $sql = "UPDATE users SET nama=:nama, email=:email WHERE id=:id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':nama' => $nama,
        ':email' => $email,
        ':id' => $id
    ]);

    echo "User berhasil diupdate";
}
?>