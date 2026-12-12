<?php
session_start();
require 'php/conn.php';



if (isset($_GET['prod_id'])) {
  $prod_id = $_GET['prod_id'];
  $result = mysqli_query($koneksi, "SELECT * FROM `produk` WHERE `prod_id`= '$prod_id'");
  $rowp = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Form</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    .card {
      margin-top: 50px;
      padding: 20px;
    }

    body {
      background-color: rgb(211, 211, 211);
    }

    input {
      margin-top: 10px;
    }
  </style>
</head>

<body class="bg-white50">
  <div class="container">
    <div class="row justify-content-center mt-5">
      <div class="col-md-6 col-lg-10">
        <div class="card shadow-lg">
          <div class="card-body">
            <h2 class="card-title text-center mb-4">Pembelian</h2>
            <form action="" method="post">
              <?php
              if (isset($_SESSION['username'])) {
                $username = $_SESSION['username'];

                $result = mysqli_query($koneksi, "SELECT * FROM `user` WHERE `username`= '$username'");
                $row = mysqli_fetch_assoc($result);


                if(isset($_GET['prod_id'])){
                  $query = "SELECT * FROM produk WHERE `prod_id` = '$prod_id' ";

                  $result = mysqli_query($koneksi, $query);

                  if(!$result){
                    die;
                  }else{
                    $rowe = mysqli_fetch_assoc($result);
                  }
                }
              ?>
                <table class="w-100">
                  <tr>
                    <td><label for="username" class="form-label">Nama penerima </label></td>
                    <td>:</td>
                    <td><input value="<?php echo $row['username'] ?>" placeholder="Masukan nama" type="text" class="form-control" id="username" name="nama" required /></td>
                  </tr>
                  <tr>
                    <td><label for="wa" class="form-label">No whatsapp:</label></td>
                    <td>:</td>
                    <td><input value="<?php echo $row['wa'] ?>" placeholder="Masukan nomor whatsapp  " type="number" class="form-control" id="wa" name="number" required /></td>
                  </tr>
                  <tr>
                    <td><label for="produk">Produk:</label></td>
                    <td>:</td>
                    <td>
                      <input type="text" value="<?php echo $rowe['nama_produk'] ?>" name="produk" class="form-control" id="produk">
                      
                    </td>
                  </tr>
                  <tr>
                    <td><label for="jumlah" class="form-label">Jumlah:</label></td>
                    <td>:</td>
                    <td><input placeholder="Masukan jumlah  " type="number" class="form-control" id="jumlah" name="jumlah" required /></td>
                  </tr>

                  <tr>
                    <td><label for="alamat">Alamat:</label></td>
                    <td>:</td>
                    <td><textarea class="form-control" name="alamat" id="alamat" cols="120" rows="3"><?php echo $row['alamat'] ?></textarea></td>
                  </tr>
                </table>
                <button type="submit" class="btn btn-success w-100 mt-3">Beli sekarang</button>
              <?php
              } else {
              ?>

                <table class="w-100">
                  <tr>
                    <td><label for="username" class="form-label">Nama penerima :</label></td>
                    <td><input placeholder="Masukan nama" type="text" class="form-control" id="username" name="nama" required /></td>
                  </tr>
                  <tr>
                    <td><label for="wa" class="form-label">No whatsapp aktif:</label></td>
                    <td><input placeholder="Masukan nomor whatsapp  " type="number" class="form-control" id="wa" name="number" required /></td>
                  </tr>
                  <tr>
                    <td><label for="produk">Produk:</label></td>
                    <td>
                      <input type="text" value="<?php echo $rowp['nama_produk'] ?>" name="barang" class="form-control" id="produk">
                      <!-- <select id="produk" name="produk">
                        <option value="volvo">Volvo</option>
                        <option value="saab">Saab</option>
                        <option value="mercedes">Mercedes</option>
                        <option value="audi">Audi</option>
                      </select> -->
                    </td>
                  </tr>
                  <tr>
                    <td><label for="jumlah" class="form-label">Jumlah:</label></td>
                    <td><input placeholder="Masukan jumlah  " type="number" class="form-control" id="jumlah" name="jumlah" required /></td>
                  </tr>

                  <tr>
                    <td><label for="alamat">Alamat:</label></td>
                    <td><textarea name="alamat" id="alamat" cols="30" rows="10"></textarea></td>
                  </tr>
                </table>
                <button type="submit" class="btn btn-success w-100 mt-3">Beli sekarang</button>
              <?php

              } ?>
            </form>

            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
              $url = "https://wa2.tamandata.com/send-message";
              $number = $_POST["number"]; // Nomor WhatsApp tanpa kode negara (misalnya, Indonesia)
              $nama = $_POST["nama"];
              $jumlah = $_POST["jumlah"];
              $alamat = $_POST["alamat"];
              $barang = $_POST["produk"];

              //$dienggonambahtekstok = "Dengan jumlah\n\n$helo";
              // Gabungkan teks tambahan dengan pesan pengguna
              $message = "Nama Penerima : $nama\nAlamat Pengiriman : $alamat \n\nProduk : \"$barang\"\ Jumlah Produk : \"$jumlah\"\n\n(YA/TIDAK)";


              // Data yang ingin Anda kirim
              $data = array(
                'session' => 'sehatyuk', //diisi dengan session key kamu
                'to' => $number,
                'text' => $message,
              );

              // Inisialisasi cURL
              $ch = curl_init($url);

              // Set opsi cURL
              curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
              curl_setopt($ch, CURLOPT_POST, 1);
              curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));

              // Eksekusi cURL dan ambil responsenya
              $response = curl_exec($ch);

              // Tutup koneksi cURL
              curl_close($ch);

              echo "<script>alert('Terima kasih telah membeli produk kita :)'); window.location.href = 'index.php';</script>";
            }
            ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap Bundle JS (Popper included) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>