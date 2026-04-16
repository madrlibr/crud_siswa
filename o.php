Berikut contoh **backend CRUD sederhana dengan PHP (native, tanpa framework)** untuk 2 tabel: `users` dan `siswa`. Menggunakan **PDO** supaya lebih aman.

---

## 1. Koneksi Database (`config.php`)

```php
<?php
$host = "localhost";
$db   = "nama_database";
$user = "root";
$pass = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Koneksi gagal: " . $e->getMessage();
}
?>
```

---

## 2. CRUD USERS

### a. Create (Tambah User)

```php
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
```

---

### b. Read (Tampil Data User)

```php
<?php
include 'config.php';

$sql = "SELECT * FROM users";
$stmt = $conn->query($sql);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($users as $user) {
    echo $user['nama'] . " - " . $user['email'] . "<br>";
}
?>
```

---

### c. Update (Edit User)

```php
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
```

---

### d. Delete (Hapus User)

```php
<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM users WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':id' => $id]);

    echo "User berhasil dihapus";
}
?>
```

---

## 3. CRUD SISWA

### a. Create (Tambah Siswa)

```php
<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $nik = $_POST['nik'];
    $kelas = $_POST['kelas'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];

    $sql = "INSERT INTO siswa (nama, nik, kelas, no_hp, alamat)
            VALUES (:nama, :nik, :kelas, :no_hp, :alamat)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':nama' => $nama,
        ':nik' => $nik,
        ':kelas' => $kelas,
        ':no_hp' => $no_hp,
        ':alamat' => $alamat
    ]);

    echo "Siswa berhasil ditambahkan";
}
?>
```

---

### b. Read (Tampil Data Siswa)

```php
<?php
include 'config.php';

$sql = "SELECT * FROM siswa";
$stmt = $conn->query($sql);
$siswa = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($siswa as $s) {
    echo $s['nama'] . " - " . $s['kelas'] . "<br>";
}
?>
```

---

### c. Update (Edit Siswa)

```php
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
```

---

### d. Delete (Hapus Siswa)

```php
<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM siswa WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':id' => $id]);

    echo "Siswa berhasil dihapus";
}
?>
```

---

## Catatan Penting (biar lebih bagus 🔥)

* Gunakan **POST untuk delete** (lebih aman dari GET)
* Tambahkan **validasi input**
* Pisahkan file:

  * `users/`
  * `siswa/`
* Bisa dikembangkan jadi **API (JSON)**

---

Kalau kamu mau, aku bisa bantu:

* bikin **frontend (HTML + Bootstrap)**
* atau jadikan ini **API REST (pakai JSON + fetch/AJAX)**
* atau **struktur folder yang rapi seperti proyek sekolah**

Tinggal bilang aja 👍