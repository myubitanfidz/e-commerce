<?php
session_start();

include 'php/conn.php';
include 'php/auth.php';

if (isset($_POST["daftar"])) {
    $username = $_POST['username'];
    $wa = $_POST['wa'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $alamat = $_POST['alamat'];
    $conpassword = $_POST['confirmpassword'];
    $user_id = uniqid(); // Generates a unique user_id

    if ($password == $conpassword) {
        $hashed_pw = password_hash($password, PASSWORD_DEFAULT);
        $sql_check_email = "SELECT * FROM user WHERE `email`='$email'";
        $result_check_email = mysqli_query($koneksi, $sql_check_email);

        if ($result_check_email->num_rows == 0) {
            // Terdapat kesalahan di bagian ini, tambahkan koma setelah $wa
            $sql_account = "INSERT INTO user (`user_id`, `username`, `wa`, `email`, `password`, `alamat`) VALUES ('$user_id', '$username', '$wa', '$email', '$hashed_pw', '$alamat')";

            $result_account = mysqli_query($koneksi, $sql_account);

            if ($result_account) {
                header("Location: login.php"); // Redirect to login page after successful registration
                exit(); 
            } else {
                $error = "Something went wrong";
            }
        } else {
            $error = "Email already used";
        }
    } else {
        $error = "Password not matched";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sing up Form</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
      .card {
        margin-top: 150px;
        padding: 20px;
      }
    </style>
  </head>
  <body>
    <div class="container">
      <div class="row justify-content-center mt-5">
        <div class="col-md-6 col-lg-10">
          <div class="card">
            <div class="card-body">
              <h2 class="card-title text-center mb-4">Daftar</h2>
              <form action="daftar.php" method="POST">
                <table class="w-100">
                  <tr>
                    <td><label for="username" class="form-label">Masukan Nama:</label></td>
                    <td><input placeholder="Masukan nama" type="text" class="form-control" id="username" name="username" required /></td>
                  </tr>
                  <tr>
                    <td><label for="wa" class="form-label">Masukan no whatsapp aktif:</label></td>
                    <td><input placeholder="Masukan no whatsapp" type="number" class="form-control" id="wa" name="wa" required /></td>
                  </tr>
                  <tr>
                    <td><label for="email" class="form-label">Email:</label></td>
                    <td><input placeholder="Masukan email" type="email" class="form-control" id="email" name="email" required /></td>
                  </tr>
                  <tr>
                    <td><label for="password" class="form-label">Password:</label></td>
                    <td><input placeholder="Masukan password" type="password" class="form-control" id="password" name="password" required /></td>
                  </tr>
                  <?php 
                    if (isset($error)) {
                      echo "<span class='text-red-500'>" . $error . "</span>";
                    }
                  ?>
                  <tr>
                    <td></td>
                    <td><input placeholder="konfirmasi password" type="password" class="form-control" id="password" name="confirmpassword" required /></td>
                  </tr>
                  <tr>
                    <td><label for="alamat" class="form-label">Masukan Alamat Rumah:</label></td>
                    <td><textarea placeholder="maasukan alamat" name="alamat" id="alamat" cols="30" rows="10"></textarea></td>
                  </tr>
                </table>
                <button name="daftar" type="submit" class="btn btn-success w-100 mt-3">Daftar</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Bootstrap Bundle JS (Popper included) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
