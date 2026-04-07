<?php
include_once '../includes/koneksi.php';
// Pastikan hanya admin yang bisa mengakses halaman ini
// session_start();
// if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
// header("Location: ../login.php");
// exit();
// }
if (isset($_GET['id'])) {
 $product_id = $_GET['id'];
 // Query untuk menghapus produk
 $sql_delete = "DELETE FROM products WHERE id = ?";
 $stmt = mysqli_prepare($conn, $sql_delete);
 mysqli_stmt_bind_param($stmt, "i", $product_id);
 if (mysqli_stmt_execute($stmt)) {
 // Redirect kembali ke halaman daftar produk dengan pesan sukses
 header("Location: dashboard.php?status=deleted"); // Ganti dashboard.php dengan halaman daftar produk Anda
 exit();
 } else {
 echo "Error: Gagal menghapus produk. " . mysqli_error($conn);
 }
 mysqli_stmt_close($stmt);
} else {
 echo "ID Produk tidak ditemukan.";
}
mysqli_close($conn);
?>