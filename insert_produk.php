<?php
session_start();

ob_start();
include 'php/conn.php';
// require_once 'header.php';

if (isset($_POST['tambah_produk'])) {
    $direktori = "foto_produk/";

    $nama_p = $_POST['nama_produk'];
    $gambar_p = $_FILES['foto_produk'];
    $harga_p = $_POST['harga_produk'];
    $detail_p = $_POST['detail_produk'];
    $deskripsi_p = $_POST['deskripsi_produk'];
    $detail_tambahan = $_POST['detail_tambahan'];
    $jenis = $_POST['jenis_produk'];

    move_uploaded_file($gambar_p['tmp_name'], $direktori . $gambar_p['name']);

    mysqli_query($koneksi, "INSERT INTO `produk` (`nama_produk`, `foto_produk`, `harga_produk`, `detail_produk`, `deskripsi_produk`, `detail_tambahan`, `jenis_produk`) 
                            VALUES ('$nama_p', '$gambar_p[name]', '$harga_p', '$detail_p', '$deskripsi_p', '$detail_tambahan', '$jenis')");

    echo "<b>File berhasil di upload";
}

ob_end_flush();
?>

<div class="container">
    <form action="insert_produk.php" method="POST" enctype="multipart/form-data">


        <label for="nama_produk">masukan nama produk</label> <br>
        <input type="text" name="nama_produk"> <br>

        <label for="foto_produk">masukan gambar produk</label> <br>
        <input type="file" name="foto_produk"> <br>

        <label for="harga_produk">masukan harga produk</label> <br>
        <input type="text" name="harga_produk" value="Rp "> <br>

        <label for="detail_produk">Masukan detail produk</label> <br>
        <input type="text" name="detail_produk"> <br>

        <label for="deskripsi_produk">Masukan deskripsi produk</label><br>
        <textarea name="deskripsi_produk" id="" cols="30" rows="10"></textarea><br>

        <label for="detail_tambahan">Masukan detail tambahan (optional)</label> <br>
        <textarea name="detail_tambahan" id="" cols="30" rows="10"></textarea> <br>

        <label for="jenis_produk">Pilih jenis </label> <br>
        <select name="jenis_produk" id="jenis">
            <option value="madu">Madu</option>
            <option value="habbatusauda">Habbatusauda</option>
            <option value="fermentasi">Fermentasi</option>
            <option value="minyak">Minyak</option>
            <option value="omega_3">Omega-3</option>
            <option value="Kurma">Kurma</option>
            <option value="Lainlain">Lain-lain</option>
        </select> <br> <br>

        <button class="btn btn-success" type="submit" name="tambah_produk">tambah produk</button>

    </form>
</div>

<?php
// require_once 'footer.php';
?>