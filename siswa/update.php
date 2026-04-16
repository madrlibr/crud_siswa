<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $nik = $_POST['nik'];
    $kelas = $_POST['kelas'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];

    $sql = "UPDATE siswa 
            SET nama=:nama, nik=:nik, kelas=:kelas, no_hp=:no_hp, alamat=:alamat 
            WHERE id=:id";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':nama' => $nama,
        ':nik' => $nik,
        ':kelas' => $kelas,
        ':no_hp' => $no_hp,
        ':alamat' => $alamat,
        ':id' => $id
    ]);

    echo "Siswa berhasil diupdate";
}
?>