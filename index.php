<?php 
session_start();

require 'php/auth.php';
include 'php/conn.php';
require_once 'header.php';




            
            $query = "SELECT * FROM produk";
            $result = mysqli_query($koneksi, $query);

            
?>
    <!-- main-area -->
    <main class="main-area fix">
      <!-- banner-area -->
      <section class="banner-area">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-xxl-8 col-xl-7 col-lg-8 col-md-10">
              <div class="banner-content text-center">
              <?php 

              if (isset($_SESSION['username'])) {
                  $username = $_SESSION['username'];
              
                  $result = mysqli_query($koneksi, "SELECT * FROM `user` WHERE `username`= '$username'");
                  $row = mysqli_fetch_assoc($result);
              ?>
                  <p class="banner-caption">.. Selamat datang !! ..</p>
                  <p class="banner-caption"><?= $row['username'] ?> </p>
                  <a href="php/logout.php">Logout ?</a>
                  <h2 class="title">Hidup hebat dengan tubuh sehat</h2>
              <?php 
              } else { 
              ?>
                  <p class="banner-caption">.. Selamat datang !! ..</p>
                  <h2 class="title">Hidup hebat dengan tubuh sehat</h2>
                  <a href="login.php" class="btn btn-two">Log in</a>
              <?php 
              } 
              ?>

              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-12">
              <div class="banner-images text-center">
                <img src="assets/img/banner/banner3.png" alt="img" class="main-img" />
                <img src="assets/img/banner/banner_round_bg.png" alt="img" class="bg-shape" />
              </div>
            </div>
          </div>
        </div>
        <div class="banner-shape one">
          <img src="assets/img/banner/banner_shape01.png" alt="shape" class="wow bannerFadeInLeft" data-wow-delay=".2s" data-wow-duration="2s" />
        </div>
        <div class="banner-shape two">
          <img src="assets/img/banner/banner_shape02.png" alt="shape" class="wow bannerFadeInRight" data-wow-delay=".2s" data-wow-duration="2s" />
        </div>
        <div class="banner-shape three">
          <img src="assets/img/banner/banner_shape03.png" alt="shape" class="wow bannerFadeInDown" data-wow-delay=".2s" data-wow-duration="2s" />
        </div>
        <div class="banner-shape four">
          <img src="assets/img/banner/banner_shape04.png" alt="shape" class="wow bannerFadeInDown" data-wow-delay=".2s" data-wow-duration="2s" />
        </div>
      </section>
      <!-- banner-area-end -->

      <!-- features-area -->
      <section id="features" class="features-area features-bg" data-background="assets/img/bg/features_bg.jpg">
        <div class="container">
          <div class="row align-items-center">
            <div class="col-xl-12 col-lg-10 order-0 order-lg-2">
            <div class="col-xl-12 col-lg-10">
              <div class="features-items-wrap">
                <div class="row justify-content-center">
                  <h2 class="tittle text-center mb-5 text-white">Tentang kami</h2>
                  <div class="col-md-6 col-sm-12">
                    <div class="features-item">
                      <div class="features-content">
                        <p class="text-justify">

                          Selamat datang di SehatYuk! Kami adalah platform e-commerce yang berkomitmen untuk membawa gaya hidup sehat ke dalam kehidupan Anda dengan mudah dan menyenangkan. Kami menyediakan produk kesehatan berkualitas tinggi serta sumber informasi dan saran praktis tentang kesehatan melalui blog, artikel, dan konten-konten interaktif lainnya.</p>


                      </div>
                    </div>
                  </div>
                  <div class="col-md-6 col-sm-12">
                    <div class="features-item">
                      <div class="features-content">
                        <p class="text-justify">
                          Dengan visi menyehatkan masyarakat, satu langkah pada satu waktu, kami mengundang Anda untuk bergabung dengan kami dalam menjalani perubahan positif menuju gaya hidup yang lebih sehat. Terima kasih telah memilih SehatYuk sebagai mitra kesehatan Anda, bersama kita bisa, SehatYuk!</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- features-area-end -->

      <!-- features-product -->
      
      <section id="paroller" class="features-products">
        <div class="container">
          <div class="features-products-wrap">
            <div class="row justify-content-center">
              <div class="col-lg-6 col-md-8">
                <div class="features-products-thumb">
                  <div class="main-img">
                    <img src="assets/img/products/Habbatussaudah.png" alt="img" />
                  </div>
                  <img src="assets/img/products/features_product_shape01.png" alt="img" class="shape-img" />
                </div>
              </div>
              <div class="col-lg-6 col-md-10">
                <div class="features-product-content">
                  <h2 class="title"><a href="shop-details.php?prod_id=6">Habbatussaudah</a></h2>
                  <h6 class="features-product-quantity">Herbal</h6>
                  <p>
                    
                    Habbatussauda, atau biji jintan hitam, adalah biji kecil berwarna hitam yang berasal dari tanaman Nigella sativa. Dipercaya memiliki beragam manfaat kesehatan, termasuk meningkatkan sistem kekebalan tubuh dan mengurangi peradangan.
                  </p>
                  <div class="features-product-bottom">
                    <a href="form-beli.php?prod_id=6" class="btn">Beli sekarang</a>
                    <span class="price">Rp 87.000.00 <span class="old-price">Rp 198.000.00</span></span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="features-products-wrap">
            <div class="row justify-content-center">
              <div class="col-lg-6 col-md-8">
                <div class="features-products-thumb">
                  <div class="main-img">
                    <img src="assets/img/products/aloevera.png" alt="img" />
                  </div>
                  <img src="assets/img/products/features_product_shape02.png" alt="img" class="shape-img" />
                </div>
              </div>
              <div class="col-lg-6 col-md-10">
                <div class="features-product-content">
                  <h2 class="title"><a href="shop-details.php?prod_id=5">Aloe vera</a></h2>
                  <h6 class="features-product-quantity">Herbal</h6>
                  <p>
                    
                    Produk aloe vera adalah gel transparan yang diekstrak dari daun tanaman lidah buaya (Aloe vera), dikenal karena sifatnya yang menyegarkan dan khasiatnya dalam meredakan iritasi kulit serta mempercepat penyembuhan luka.
                  </p>
                  <div class="features-product-bottom">
                    <a href="form-beli.php?prod_id=5" class="btn">Beli sekarang</a>
                    <span class="price">Rp 96.000.00 <span class="old-price">Rp 252.000.00</span></span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="fp-shapes-wrap">
          <div class="fp-shape-one">
            <img
              src="assets/img/others/features_sec_shape01.png"
              alt="shape"
              class="paroller"
              data-paroller-factor="0.25"
              data-paroller-factor-lg="0.20"
              data-paroller-factor-md="0.25"
              data-paroller-factor-sm="0.10"
              data-paroller-type="foreground"
              data-paroller-direction="vertical"
            />
          </div>
          <div class="fp-shape-two">
            <img
              src="assets/img/others/features_sec_shape02.png"
              alt="shape"
              class="paroller"
              data-paroller-factor="-0.25"
              data-paroller-factor-lg="0.20"
              data-paroller-factor-md="0.25"
              data-paroller-factor-sm="0.10"
              data-paroller-type="foreground"
              data-paroller-direction="vertical"
            />
          </div>
          <div class="fp-shape-three">
            <img
              src="assets/img/others/features_sec_shape03.png"
              alt="shape"
              class="paroller"
              data-paroller-factor="0.25"
              data-paroller-factor-lg="0.20"
              data-paroller-factor-md="0.25"
              data-paroller-factor-sm="0.10"
              data-paroller-type="foreground"
              data-paroller-direction="vertical"
            />
          </div>
        </div>
        <div class="fp-circle one"></div>
        <div class="fp-circle two"></div>
        <div class="fp-circle three"></div>
        <div class="fp-circle four"></div>
        <div class="fp-circle five"></div>
      </section>
      <!-- features-product-end -->

      <!-- shop-area -->
      
            <section class="home-shop-area">
                <div class="container">
                    <div class="row home-shop-active">
                      

                      <?php 
                        $query = "SELECT * FROM produk LIMIT 0, 6";
                        $result_query = mysqli_query($koneksi, $query);
                        
                        if (!$result_query) {
                            die("Gagal: " . mysqli_error($koneksi));
                        } else {
                            $looping_shop_area = true; // Variabel untuk menandai apakah masih dalam area yang ingin di-loop
                            while($row = mysqli_fetch_assoc($result_query)) {
                                // Cek apakah masih dalam area yang ingin di-loop
                                if ($looping_shop_area) {
                        ?>
                        <div class="col-xl-3"> 
                            <div class="home-shop-item">
                                <div class="home-shop-thumb">
                                    <a href="shop-details.php?prod_id=<?php echo $row['prod_id']; ?>">
                                        <img src="foto_produk/<?php echo $row['foto_produk']; ?>" alt="<?php echo $row['nama_produk']; ?>" >
                                    </a>
                                </div>
                                <div class="home-shop-content">
                                    <h4 class="title"><a href="shop-details.php?prod_id=<?php echo $row['prod_id']; ?>"><?php echo $row['nama_produk']; ?></a></h4>
                                    <span class="home-shop-price"><?php echo $row['harga_produk']; ?></span>
                                    <div class="home-shop-rating">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star-half-alt"></i>
                                        <span class="total-rating">(30)</span>
                                    </div>
                                    <div class="shop-content-bottom">
                                      <?php
                                    
                                                                    
                                    if(isset($_SESSION['username']) && $_SESSION['username'] == 'admin') {
                                        // Jika username adalah 'admin', tampilkan kedua tombol
                                    ?>
                                        <a href="form-beli.php?prod_id=<?= $row['prod_id']; ?>" class="btn btn-two">Beli sekarang</a>
                                        <a href="update-produk.php?prod_id=<?= $row['prod_id']; ?>" class="btn btn-two">Update Produk</a>
                                    <?php  
                                    } else {
                                        // Jika bukan 'admin', tampilkan tombol Buy Now saja
                                    ?>
                                        <a href="form-beli.php?prod_id=<?= $row['prod_id']; ?>" class="btn btn-two">Beli sekarang</a>
                                    <?php
                                    }
                                    ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                          } else {
                              // Jika sudah melewati tag <!-- shop-area-end -->, keluar dari loop
                              break;
                          }
                      }
                  }
                  ?>
                    </div>
                </div>
            </section>

      <!-- shop-area-end -->

      

      

      <!-- pricing-area -->
      <section id="pricing" class="pricing-area gray-bg">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-8">
              <div class="section-title text-center mb-55">
                <p class="sub-title">.. Sehatyuk ..</p>
                <h2 class="title">Paket madu</h2>
              </div>
            </div>
          </div>
          <div class="pricing-wrap">
            <div class="row align-items-end justify-content-center">
              <div class="col-lg-4 col-md-6 col-sm-9">
                <div class="pricing-item mb-30 regular">
                  <div class="pricing__box text-center">
                    <div class="pricing-hade">
                      <span>1 botol</span>
                      <h3 class="title">Madu</h3>
                      <p>(1 x 250ml)</p>
                    </div>
                    <div class="pricing-img">
                      <img src="assets/img/products/madu2.png" alt="img" />
                    </div>
                    <div class="pricing-price">
                      <h4 class="price">Rp 260.000.00</h4>
                      <span
                        >per <br />
                        Botol</span
                      >
                    </div>
                    <h5 class="total">(Rp 260.000.00)</h5>
                    <div class="price-savings">
                      
                      <span>&nbsp;</span>
                    </div>
                    <div class="pricing-btn mb-15">
                      <a href="https://wa.link/v37tsm">Beli sekarang</a>
                    </div>
                    <div class="bottom-img">
                      <img src="assets/img/others/pricing_bottom_img.png" alt="card" />
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-4 col-md-6 col-sm-9">
                <div class="pricing-item mb-30 popular-plan">
                  <div class="pricing-title text-center mb-10">
                    <h4 class="title">★ Paling populer ★</h4>
                  </div>
                  <div class="pricing__box text-center">
                    <div class="pricing-hade">
                      <span>3 Botol</span>
                      <h3 class="title">Madu</h3>
                      <p>(4 x 250ml)</p>
                    </div>
                    <div class="pricing-img">
                      <img src="assets/img/others/paket4.png" alt="img" />
                    </div>
                    <div class="pricing-price">
                      <h4 class="price">Rp 65.000.00</h4>
                      <span
                        >per <br />
                        botol</span
                      >
                    </div>
                    <h5 class="total">(Rp 780.000.00)</h5>
                    <div class="price-savings">
                      <h4 class="save">Diskon 25%</h4>
                      <span>+ Gratis ongkir</span>
                    </div>
                    <div class="pricing-btn mb-15">
                      <a href="https://wa.link/v37tsm">Beli sekarang</a>
                    </div>
                    <div class="bottom-img">
                      <img src="assets/img/others/pricing_bottom_img.png" alt="card" />
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-4 col-md-6 col-sm-9">
                <div class="pricing-item mb-30 best-value-plan">
                  <div class="pricing-title text-center mb-10">
                    <h4 class="title">✓ Nilai terbaik</h4>
                  </div>
                  <div class="pricing__box text-center">
                    <div class="pricing-hade">
                      <span>6 Botol</span>
                      <h3 class="title">Madu</h3>
                      <p>(6 x 250ml)</p>
                    </div>
                    <div class="pricing-img">
                      <img src="assets/img/others/paket6.png" alt="img" />
                    </div>
                    <div class="pricing-price">
                      <h4 class="price">Rp 50.000.00</h4>
                      <span
                        >per <br />
                        Botol</span
                      >
                    </div>
                    <h5 class="total">(Rp 1.000.000.00)</h5>
                    <div class="price-savings">
                      <h4 class="save">Diskon 40%</h4>
                      <span>+ Gratis ongkir</span>
                    </div>
                    <div class="pricing-btn mb-15">
                      <a href="https://wa.link/v37tsm">Beli sekarang</a>
                    </div>
                    <div class="bottom-img">
                      <img src="assets/img/others/pricing_bottom_img.png" alt="img" />
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- pricing-area-end -->

      <!-- testimonial-area -->
      <section class="testimonial-area testimonial-bg" >
        <div class="testimonial-overlay"></div>
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-xxl-8 col-xl-9 col-lg-11">
              <div class="testimonial-active">
                <div class="testimonial-item text-center">
                  <div class="testimonial-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                  </div>
                  <p>"Saya telah menggunakan produk herbal dari SehatYuk selama 3 bulan terakhir dan hasilnya luar biasa! Merasa lebih bertenaga dan segar setiap hari. Terima kasih SehatYuk!"</p>
                  <div class="testimonial-avatar-wrap">
                    <div class="testi-avatar-img">
                      <img src="assets/img/others/test_profile.jpeg" alt="img" />
                    </div>
                    <div class="testi-avatar-info">
                      <h5 class="name">Thoriq mustafidh</h5>
                    </div>
                  </div>
                </div>
                <div class="testimonial-item text-center">
                  <div class="testimonial-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                  </div>
                  <p>"SehatYuk benar-benar membuat perbedaan dalam hidup saya. Dengan rutin mengonsumsi produk herbal mereka, saya merasakan peningkatan sistem kekebalan tubuh dan stamina yang lebih baik. Saya sangat merekomendasikannya kepada siapa pun yang mencari solusi alami untuk kesehatan mereka."</p>
                  <div class="testimonial-avatar-wrap">
                    <div class="testi-avatar-img">
                      <img src="assets/img/others/test_profile02.jpeg" alt="img" />
                    </div>
                    <div class="testi-avatar-info">
                      <h5 class="name">Taeh Yung</h5>
                    </div>
                  </div>
                </div>
                <div class="testimonial-item text-center">
                  <div class="testimonial-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                  </div>
                  <p> "Sebagai santri yang sibuk, kesehatan saya sangat penting. Saya sangat bersyukur menemukan produk herbal SehatYuk yang membantu saya menjaga kesehatan dengan cara alami. Saya merasa lebih segar dan berenergi setiap hari, dan ini membantu saya dalam menjalani rutinitas harian dengan lebih baik."</p>
                  <div class="testimonial-avatar-wrap">
                    <div class="testi-avatar-img">
                      <img src="assets/img/others/test_profile03.jpeg" alt="img" />
                    </div>
                    <div class="testi-avatar-info">
                      <h5 class="name">Arjun rizki</h5>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- testimonial-area-end -->

      <!-- blog-post-area -->
      <section id="news" class="blog-post-area">
        <div class="container">
          <div class="blog-inner-wrapper">
            <div class="row justify-content-center">
              <div class="col-lg-6 col-md-10">
                <div class="blog-posts-wrapper">
                  <div class="section-title mb-50">
                    <p class="sub-title">.. SehatYuk ..</p>
                    <h2 class="title">Gaya hidup sehat</h2>
                  </div>
                  <div class="blog-post-item">
                    <a href="blog-details.html"><div class="blog-post-thumb" data-background="assets/img/blog/food.jpg"></div></a>
                    <div class="blog-post-content">
                      <div class="content-top">
                        <div class="tags"><a href="#">Tips & Trik</a></div>
                        <span class="date"><i class="far fa-clock"></i> 12 Hari yang lalu</span>
                      </div>
                      <h3 class="title"><a href="polamakan.php">Bagaimana cara mengatur pola makan yang baik?</a></h3>
                      <div class="content-bottom">
                        <ul class="list-wrap">
                          <li class="user">Diposting oleh - <a href="#">Admin</a></li>
                          <li class="comments"><i class="far fa-envelope"></i> 24</li>
                          <li class="viewers"><i class="far fa-eye"></i> 77k</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <div class="blog-post-item">
                    <a href="blog-details.html"><div class="blog-post-thumb" data-background="assets/img/blog/clock.jpg"></div></a>
                    <div class="blog-post-content">
                      <div class="content-top">
                        <div class="tags"><a href="#">Tips & Trik</a></div>
                        <span class="date"><i class="far fa-clock"></i> 12 Hari yang lalu</span>
                      </div>
                      <h3 class="title"><a href="rutinitas-harian.php">Bagaimana cara mengatur rutinitas harian yang baik?</a></h3>
                      <div class="content-bottom">
                        <ul class="list-wrap">
                          <li class="user">Diposting oleh - <a href="#">Admin</a></li>
                          <li class="comments"><i class="far fa-envelope"></i> 29</li>
                          <li class="viewers"><i class="far fa-eye"></i> 87k</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <div class="blog-post-item">
                    <a href="blog-details.html"><div class="blog-post-thumb" data-background="assets/img/blog/sport&clock.jpg"></div></a>
                    <div class="blog-post-content">
                      <div class="content-top">
                        <div class="tags"><a href="#">Tips & Trik</a></div>
                        <span class="date"><i class="far fa-clock"></i> 12 Hari yang lalu</span>
                      </div>
                      <h3 class="title"><a href="waktu-olahraga.php">Bagaimana cara mengatur jam olahraga yang baik?</a></h3>
                      <div class="content-bottom">
                        <ul class="list-wrap">
                          <li class="user">Diposting oleh - <a href="#">Admin</a></li>
                          <li class="comments"><i class="far fa-envelope"></i> 19</li>
                          <li class="viewers"><i class="far fa-eye"></i> 47k</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6 col-md-10">
                <div class="faq-wrapper">
                  <div class="section-title mb-50">
                    <p class="sub-title">.. SehatYuk ..</p>
                    <h2 class="title">tips & trik lainya...</h2>
                  </div>
                  <div class="accordion" id="accordionExample">
                    <div class="blog-post-item">
                      <a href="blog-details.html"><div class="blog-post-thumb" data-background="assets/img/blog/timbangan1.jpg"></div></a>
                      <div class="blog-post-content">
                        <div class="content-top">
                          <div class="tags"><a href="#">Tips & Trik</a></div>
                          <span class="date"><i class="far fa-clock"></i> 12 Hari yang lalu</span>
                        </div>
                        <h3 class="title"><a href="+berat.php">Bagaimana caranya menambahkan berat badan mu</a></h3>
                        <div class="content-bottom">
                          <ul class="list-wrap">
                            <li class="user">Diposting oleh - <a href="#">Admin</a></li>
                            <li class="comments"><i class="far fa-envelope"></i> 35</li>
                            <li class="viewers"><i class="far fa-eye"></i> 78k</li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="blog-post-item">
                      <a href="blog-details.html"><div class="blog-post-thumb" data-background="assets/img/blog/timbangan2.jpg"></div></a>
                      <div class="blog-post-content">
                        <div class="content-top">
                          <div class="tags"><a href="#">Tips & Trik</a></div>
                          <span class="date"><i class="far fa-clock"></i> 12 Hari yang lalu</span>
                        </div>
                        <h3 class="title"><a href="-berat.php">Bagaimana caranya menurunkan berat badan mu</a></h3>
                        <div class="content-bottom">
                          <ul class="list-wrap">
                            <li class="user">Diposting oleh - <a href="#">Admin</a></li>
                            <li class="comments"><i class="far fa-envelope"></i> 22</li>
                            <li class="viewers"><i class="far fa-eye"></i> 46k</li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="blog-post-item">
                      <a href="blog-details.html"><div class="blog-post-thumb" data-background="assets/img/blog/tinggi.jpg"></div></a>
                      <div class="blog-post-content">
                        <div class="content-top">
                          <div class="tags"><a href="#">Tips & Trik</a></div>
                          <span class="date"><i class="far fa-clock"></i> 12 Hari yang lalu</span>
                        </div>
                        <h3 class="title"><a href="tinggi.php">Bagaimana caranya menambahkan tinggi badan mu</a></h3>
                        <div class="content-bottom">
                          <ul class="list-wrap">
                            <li class="user">Diposting oleh - <a href="#">Admin</a></li>
                            <li class="comments"><i class="far fa-envelope"></i> 40</li>
                            <li class="viewers"><i class="far fa-eye"></i> 105k</li>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="blog-bg-shape one"></div>
        <div class="blog-bg-shape two"></div>
      </section>
      <!-- blog-post-area-end -->
    </main>
    <!-- main-area-end -->

    <?php 
   require_once 'footer.php';
   ?>