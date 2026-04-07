<?php
    include_once '../includes/koneksi.php'; // Hubungkan ke database
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_produk = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];
    $gambar = $_FILES['gambar']['name'];
    $target_dir = "../uploads/"; // Folder untuk menyimpan gambar
    $target_file = $target_dir . basename($gambar);
    // Pindahkan file gambar ke folder uploads
    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
    $sql = "INSERT INTO products (nama_produk, harga, stok, deskripsi, gambar)
    VALUES ('$nama_produk', '$harga', '$stok', '$deskripsi', '$gambar')";
    if (mysqli_query($conn, $sql)) {
    echo "Produk berhasil ditambahkan.";
    } else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
    } else {
    echo "Gagal mengupload gambar.";
    }
    }
?>
<!-- Form Tambah Produk -->

<a href="dashboard.php">Kembali Ke Dashboard</a><br><br><br><br>

<form action="" method="post" enctype="multipart/form-data">
    <label for="nama_produk">Nama Produk:</label>
    <input type="text" id="nama_produk" name="nama_produk" required><br><br>
    <label for="harga">Harga:</label>
    <input type="number" id="harga" name="harga" required><br><br>
    <label for="stok">Stok:</label>
    <input type="number" id="stok" name="stok" required><br><br>
    <label for="deskripsi">Deskripsi:</label>
    <textarea id="deskripsi" name="deskripsi"></textarea><br><br>
    <label for="gambar">Gambar Produk:</label>
    <input type="file" id="gambar" name="gambar" accept="image/*"><br><br>
    <button type="submit">Tambah Produk</button><br><br>

</form>