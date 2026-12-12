<?php
session_start();

include 'php/conn.php';
include 'php/auth.php';

if (isset($_POST["masuk"])) {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $sql = "SELECT * FROM `user` WHERE email = '$email'";
  $result = mysqli_query($koneksi, $sql);

  if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);
    $hashed_pw = $row['password'];

    if (password_verify($password, $hashed_pw)) {
      $_SESSION['user_id'] = $row['user_id'];
      $_SESSION['username'] = $row['username'];
      header("Location: index.php");
      exit();
    }
  }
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
              <h2 class="card-title text-center mb-4">Masuk</h2>
              <form action="login.php" method="post">
                <table class="w-100">
                  <tr>
                    <td><label for="email" class="form-label">E-mail:</label></td>
                    <td><input placeholder="Masukan email" type="text" class="form-control" id="email" name="email" required /></td>
                  </tr>
                  <tr>
                    <td><label for="password" class="form-label">Password:</label></td>
                    <td><input placeholder="Masukan password  " type="password" class="form-control" id="password" name="password" required /></td>
                  </tr>
                </table>
                <button name="masuk" type="submit" class="btn btn-success w-100 mt-3">Masuk</button>
                <a href="daftar.php">belum punya akun?</a>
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
