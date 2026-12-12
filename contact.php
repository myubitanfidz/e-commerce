<?php 
session_start();

ob_start();
require 'php/auth.php';
require 'php/conn.php';
require_once 'header.php';





if(isset($_POST['kontak'])){

    $fullname = $_POST['full_name'];
    $email = $_POST['email'];
    $pesan = $_POST['pesan'];


    $query = "INSERT INTO `kontak` (`id`, `full_name`, `email`,  `pesan`) VALUES ('', '$fullname', '$email',  '$pesan')";
    $result = mysqli_query($koneksi,$query);

    if(!$result){
        die("Query failed: " . mysqli_error($koneksi)); 
    } else {
        echo "<script>alert('Terima kasih telah mengirimkan pesan :)'); window.location.href = 'contact.php';</script>";

        exit(); 
    }
}


ob_end_flush();
?>

        <!-- main-area -->
        <main class="main-area fix">

            <!-- breadcrumb-area -->
            <section class="breadcrumb-area breadcrumb-bg">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-xl-10">
                            <div class="breadcrumb-content text-center">
                                <h2 class="title">Kontak kami</h2>
                                <nav aria-label="Breadcrumbs" class="breadcrumb-trail">
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item trail-item trail-begin">
                                            <a href="index.php"><span>Rumah</span></a>
                                        </li>
                                        <li class="breadcrumb-item trail-item trail-end"><span>Kontak kami</span></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="video-shape one"><img src="assets/img/others/video_shape01.png" alt="shape"></div>
                <div class="video-shape two"><img src="assets/img/others/video_shape02.png" alt="shape"></div>
            </section>
            <!-- breadcrumb-area-end -->

            <!-- contact-area -->
            <section class="contact-area">
                <div class="container">
                    <div class="contact-box-wrapper">
                        <div class="row justify-content-center">
                            <div class="col-lg-6 col-md-6 col-sm-12">
                                <div class="contact-box">
                                    <div class="contact-icon">
                                        <span class="overlay-icon"><i class="fas fa-check"></i></span>
                                        <i class="far fa-map"></i>
                                    </div>
                                    <div class="contact-content">
                                        <h5 class="title">Alamat</h5>
                                        <p class="contact-desc">8MVW+GM7, Tapos I, Kec. Tenjolaya, Kabupaten Bogor, Jawa Barat 16370</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12">
                                <div class="contact-box">
                                    <div class="contact-icon">
                                        <span class="overlay-icon"><i class="fas fa-check"></i></span>
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    <div class="contact-content">
                                        <h5 class="title">Nomor telepon</h5>
                                        <p class="contact-desc">+62 851 7151 2508</p>
                                    </div>
                                </div>
                            </div>
                            
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- contact-area-end -->

           

        </main>
        <!-- main-area-end -->

        <?php 
   require_once 'footer.php';
   ?>