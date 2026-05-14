<?php
session_start();
include 'koneksi.php';

if(isset($_SESSION['nama'])){
    header("Location: dashboard.php");
    exit;
}

$pesan = "";

if(isset($_POST['register'])){

    $nama = trim($_POST['nama']);
    $password = $_POST['password'];

    if(strlen($password) < 6){

        $pesan = "Password minimal 6 karakter!";

    } else {

        $cek = mysqli_query($conn,
            "SELECT * FROM users WHERE nama='$nama'"
        );

        if(mysqli_num_rows($cek) > 0){

            $pesan = "Nama sudah digunakan!";

        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            mysqli_query($conn,
                "INSERT INTO users(nama,password,role)
                 VALUES('$nama','$hash','user')"
            );

        //   mysqli_query($conn,
        //     "INSERT INTO users(nama,password,role)
        //      VALUES('$nama','$hash','admin')"
        //   );

            $pesan = "Registrasi berhasil!";
        }
    }
}

if(isset($_POST['login'])){

    $nama = trim($_POST['nama']);
    $password = $_POST['password'];

    $query = mysqli_query($conn,
        "SELECT * FROM users WHERE nama='$nama'"
    );

    if(mysqli_num_rows($query) > 0){

        $data = mysqli_fetch_assoc($query);

        if(password_verify($password, $data['password'])){

            $_SESSION['nama'] = $data['nama'];
            $_SESSION['role'] = $data['role'];

            header("Location: dashboard.php");
            exit;

        } else {

            $pesan = "Password salah!";
        }

    } else {

        $pesan = "User tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Register</title>
</head>
<body>

<?php
if($pesan != ""){
    echo "<h3>$pesan</h3>";
}
?>

<h2>Registrasi</h2>

<form method="POST">

    <input type="text"
           name="nama"
           placeholder="Nama Pengguna"
           required><br><br>

    <input type="password"
           name="password"
           placeholder="Password"
           required><br><br>

    <button type="submit" name="register">
        Register
    </button>

</form>

<hr>

<h2>Login</h2>

<form method="POST">

    <input type="text"
           name="nama"
           placeholder="Nama Pengguna"
           required><br><br>

    <input type="password"
           name="password"
           placeholder="Password"
           required><br><br>

    <button type="submit" name="login">
        Login
    </button>

</form>

</body>
</html>