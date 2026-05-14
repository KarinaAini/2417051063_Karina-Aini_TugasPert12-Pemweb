<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['nama'])){
    header("Location: auth.php");
    exit;
}

if($_SESSION['role'] != 'admin'){
    die("Akses ditolak!");
}

$id = (int) $_GET['id'];

$query = mysqli_query($conn,
    "SELECT * FROM users WHERE id=$id"
);

$data = mysqli_fetch_assoc($query);

if(isset($_POST['update'])){

    $nama = $_POST['nama'];
    $password = $_POST['password'];

    if(!empty($password)){

        $hash = password_hash($password, PASSWORD_DEFAULT);

        mysqli_query($conn,
            "UPDATE users
             SET nama='$nama',
                 password='$hash'
             WHERE id=$id"
        );

    } else {

        mysqli_query($conn,
            "UPDATE users
             SET nama='$nama'
             WHERE id=$id"
        );
    }

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>

<h2>Edit Data Pengguna</h2>

<form method="POST">

    Nama Pengguna:<br>

    <input type="text"
           name="nama"
           value="<?= htmlspecialchars($data['nama']); ?>"
           required><br><br>

    Password Baru:<br>

    <input type="password"
           name="password"
           placeholder="Kosongkan jika tidak diubah"><br><br>

    <button type="submit" name="update">
        Simpan Perubahan
    </button>

    <a href="dashboard.php">
        <button type="button">Batal</button>
    </a>

</form>

</body>
</html>