<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['nama'])){
    header("Location: auth.php");
    exit;
}

$nama = $_SESSION['nama'];
$role = $_SESSION['role'];

if(isset($_GET['hapus']) && $role == 'admin'){

    $id = (int) $_GET['hapus'];

    mysqli_query($conn,
        "DELETE FROM users WHERE id=$id"
    );

    header("Location: dashboard.php");
    exit;
}

$data = mysqli_query($conn,
    "SELECT * FROM users ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Selamat Datang, <?= htmlspecialchars($nama); ?>!</h2>

<a href="logout.php">
    <button>Logout</button>
</a>

<?php if($role == 'admin'): ?>

    <h3>Menu Admin: Kelola Pengguna</h3>

    <table border="1" cellpadding="5">

        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Aksi</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($data)): ?>

        <tr>

            <td><?= $row['id']; ?></td>

            <td><?= htmlspecialchars($row['nama']); ?></td>

            <td>

                <a href="edit.php?id=<?= $row['id']; ?>">
                    <button>Edit</button>
                </a>

                <a href="dashboard.php?hapus=<?= $row['id']; ?>"
                   onclick="return confirm('Hapus user?')">

                    <button>Hapus</button>

                </a>

            </td>

        </tr>

        <?php endwhile; ?>

    </table>

<?php else: ?>

    <p>User biasa tidak memiliki akses admin.</p>

<?php endif; ?>

</body>
</html>