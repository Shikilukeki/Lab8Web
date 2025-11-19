<?php
error_reporting(E_ALL);
include_once "koneksi.php";

if (isset($_POST['submit'])) {
    $id         = $_POST['id'];
    $nama       = $_POST['nama'];
    $kategori   = $_POST['kategori'];
    $harga_jual = $_POST['harga_jual'];
    $harga_beli = $_POST['harga_beli'];
    $stok       = $_POST['stok'];
    $file       = $_FILES['file_gambar'];

    $gambar = null;

    if ($file['error'] == 0) {
        $filename    = str_replace(" ", "_", $file['name']);
        $destination = "gambar/" . $filename;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            $gambar = $destination;
        }
    }

    $sql = "UPDATE data_barang SET 
                nama='$nama', 
                kategori='$kategori',
                harga_jual='$harga_jual',
                harga_beli='$harga_beli',
                stok='$stok'";

    if (!empty($gambar)) {
        $sql .= ", gambar='$gambar'";
    }

    $sql .= " WHERE id_barang='$id'";

    mysqli_query($conn, $sql);

    header("Location: index.php");
}

$id = $_GET['id'];
$sql = "SELECT * FROM data_barang WHERE id_barang='$id'";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_array($result);

function is_select($val, $curr) {
    return $val == $curr ? "selected" : "";
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <link href="style.css" rel="stylesheet" />
    <title>Ubah Barang</title>
</head>
<body>
<div class="container">
    <h1>Ubah Barang</h1>
    <div class="main">
        <form action="ubah.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $data['id_barang']; ?>">

            <label>Nama Barang</label>
            <input type="text" name="nama" value="<?= $data['nama']; ?>"><br>

            <label>Kategori</label>
            <select name="kategori">
                <option value="Komputer"   <?= is_select("Komputer", $data['kategori']); ?>>Komputer</option>
                <option value="Elektronik" <?= is_select("Elektronik", $data['kategori']); ?>>Elektronik</option>
                <option value="Hand Phone" <?= is_select("Hand Phone", $data['kategori']); ?>>Hand Phone</option>
            </select><br>

            <label>Harga Jual</label>
            <input type="text" name="harga_jual" value="<?= $data['harga_jual']; ?>"><br>

            <label>Harga Beli</label>
            <input type="text" name="harga_beli" value="<?= $data['harga_beli']; ?>"><br>

            <label>Stok</label>
            <input type="text" name="stok" value="<?= $data['stok']; ?>"><br>

            <label>File Gambar</label>
            <input type="file" name="file_gambar"><br><br>

            <input type="submit" name="submit" value="Simpan">
        </form>
    </div>
</div>
</body>
</html>
