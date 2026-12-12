<?php
include 'php/conn.php';
function query($query){
    global $koneksi;

    $result = mysqli_query($koneksi, $query);

    $rows = [];
    while($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
    }

    return $rows; 
}

function cari($keyword){
    global $koneksi; 

    $query = "SELECT * FROM produk WHERE 
              nama_produk LIKE '%$keyword%' OR 
              harga_pproduk LIKE '%$keyword%' OR 
              detail_produk LIKE '%$keyword%' OR
              deskripsi_produk LIKE '%$keyword%' OR
              detail_tambahan LIKE '%$keyword%'"; 

    return query($query);
}


function filter($produk){
    global $koneksi; 

    $query = "SELECT * FROM produk WHERE  
              jenis = '$produk'";

              return query($query);
}






function registrasi($data) {
    global $koneksi;

    $username = strtolower(stripcslashes($data['username']));
    $password = mysqli_real_escape_string($koneksi, $data['password']);
    $password2 = mysqli_real_escape_string($koneksi, $data['password2']);

    if($password !== $password2) {
        echo "<script> 
            alert('Konfirmasi password tidak sesuai');
            window.location.href = 'daftar.php';
        </script>";
        return false;
    }
}
?>
