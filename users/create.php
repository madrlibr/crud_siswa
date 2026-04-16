<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (nama, email, password, created_at)
            VALUES (:nama, :email, :password, NOW())";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':nama' => $nama,
        ':email' => $email,
        ':password' => $password
    ]);

    echo "User berhasil ditambahkan";
}
?>