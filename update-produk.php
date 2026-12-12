<?php
session_start();

ob_start();
include 'php/conn.php';

ob_end_flush();


if(isset($_GET['prod_id'])){
    $prod_id = $_GET['prod_id'];
    $query = "SELECT * FROM `produk` WHERE `prod_id` = '$prod_id'";
    $result = mysqli_query($koneksi, $query);
    
    if(!$result){
        die(mysqli_error($koneksi));
    } else {
        $row = mysqli_fetch_assoc($result);
    }
}

if(isset($_POST['update_produk'])){

    if(isset($_GET['prod_id_new'])){
        $prod_idnew = $_GET['prod_id_new'];
    }

    $direktori = "foto_produk/";

    $nama_p = $_POST['nama_produk'];
    $gambar_p = $_FILES['foto_produk']['name']; 
    $harga_p = $_POST['harga_produk'];
    $detail_p = $_POST['detail_produk'];
    $deskripsi_p = $_POST['deskripsi_produk'];
    $detail_tambahan = $_POST['detail_tambahan'];
    $jenis = $_POST['jenis_produk'];

    move_uploaded_file($_FILES['foto_produk']['tmp_name'], $direktori . $gambar_p); 

    $query = "UPDATE `produk` SET `nama_produk` = '$nama_p', `foto_produk` = '$gambar_p',
    `harga_produk` = '$harga_p', `detail_produk` = '$detail_p', `deskripsi_produk` = '$deskripsi_p',
    `detail_tambahan` = '$detail_tambahan', `jenis_produk` = '$jenis' WHERE `prod_id` = '$prod_idnew'";

    $result = mysqli_query($koneksi, $query);

    if(!$result){
        die('gagal' . mysqli_error($koneksi));
    } else {
        // Update successful
    }
}
?>

<div class="container">
    <form action="update_produk.php?prod_id_new=<?php echo $prod_idnew;  ?>" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="prod_id" value="<?php echo $row['prod_id']; ?>">

        <label for="nama_produk">Masukkan nama produk</label> <br>
        <input type="text" name="nama_produk" value="<?php echo $row['nama_produk']; ?>">  <br>

        <label for="foto_produk">Masukkan gambar produk</label> <br>
        <img src="foto_produk/<?php echo $row['foto_produk']; ?>" alt="Gambar Produk" width="150"> <br>
        <input type="file" name="foto_produk"> <br>

        <label for="harga_produk">Masukkan harga produk</label> <br>
        <input type="text" name="harga_produk" value="<?php echo $row['harga_produk']; ?>"> <br>

        <label for="detail_produk">Masukkan detail produk</label> <br>
        <input type="text" name="detail_produk" value="<?php echo $row['detail_produk']; ?>"> <br>

        <label for="deskripsi_produk">Masukkan deskripsi produk</label><br>
        <textarea name="deskripsi_produk" id="" cols="30" rows="10"><?php echo $row['deskripsi_produk']; ?></textarea><br>

        <label for="detail_tambahan">Masukkan detail tambahan (optional)</label> <br>
        <textarea name="detail_tambahan" id="" cols="30" rows="10"><?php echo $row['detail_tambahan']; ?></textarea> <br>

        <label for="jenis_produk">Pilih jenis</label> <br>
        <select name="jenis_produk" id="jenis">
            <option value="madu" <?php if($row['jenis_produk'] == 'madu') echo 'selected'; ?>>Madu</option>
            <option value="habbatusauda" <?php if($row['jenis_produk'] == 'habbatusauda') echo 'selected'; ?>>Habbatusauda</option>
            <option value="fermentasi" <?php if($row['jenis_produk'] == 'fermentasi') echo 'selected'; ?>>Fermentasi</option>
            <option value="minyak" <?php if($row['jenis_produk'] == 'minyak') echo 'selected'; ?>>Minyak</option>
            <option value="omega_3" <?php if($row['jenis_produk'] == 'omega_3') echo 'selected'; ?>>Omega-3</option>
            <option value="kurma" <?php if($row['jenis_produk'] == 'kurma') echo 'selected'; ?>>Kurma</option>
            <option value="lainlain" <?php if($row['jenis_produk'] == 'lainlain') echo 'selected'; ?>>Lain-lain</option>
        </select> <br> <br>

        <input class="btn btn-success" type="submit" name="update_produk" value="update produk" ></input>
    </form>
</div>
