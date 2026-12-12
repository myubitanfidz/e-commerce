<?php 

$server = "localhost";
$username = "root";
$password = "";
$database =  "sehat_yuk";

$koneksi = mysqli_connect($server, $username, $password, $database);


    if(!$koneksi){
        die("koneksi gagal");

    }




?>