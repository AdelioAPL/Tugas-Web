<?php
session_start();
include '../includes/koneksi.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}


include_once '../includes/koneksi.php'; // Pastikan path benar
$sql = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
// Cek jika ada produk
if (mysqli_num_rows($result) > 0) {
 // Data produk akan di-loop di bagian HTML
} else {
 echo "<p>Belum ada produk yang tersedia.</p>";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../css/styleadmindash.css">
</head>
<body>
    <h2>Dashboard Admin</h2>
    <a href="tambah_produk.php">+ Tambah Produk</a>
    <a href="../logout.php">Logout</a>
    
    <table border="1" style="width:100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
    <?php while($row = mysqli_fetch_assoc($result)) : ?>
            <tr>
                <td><img src="../uploads/<?= $row['gambar'] ?>" alt="Product Image" style="width:100px; height:80px; object-fit:cover;"></td>
                <td><?= $row['nama_produk'] ?></td>
                <td>Rp <?= $row['harga'] ?></td>
                <td><?= $row['stok'] ?></td>
                <td>
                    <a href="edit_produk.php?id=<?= $row['id'] ?>">Edit</a> |
                    <a href="delete_produk.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin?')">Hapus</a>
                </td>
            </tr>
    <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>