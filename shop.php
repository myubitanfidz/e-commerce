<?php 
session_start();

require 'php/auth.php';
require 'php/conn.php';
require_once 'header.php';





if(isset($_POST['filter'])){
    $result = filter($_POST['jenis']);
}
?>

?>

        <!-- main-area -->
        <main class="main-area fix">

            <!-- breadcrumb-area -->
            <section class="breadcrumb-area breadcrumb-bg">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-xl-10">
                            <div class="breadcrumb-content text-center">
                                <h2 class="title">Our Shop</h2>
                                <nav aria-label="Breadcrumbs" class="breadcrumb-trail">
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item trail-item trail-begin">
                                            <a href="index.php"><span>Home</span></a>
                                        </li>
                                        <li class="breadcrumb-item trail-item trail-end"><span>Our Shop</span></li>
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

            <div class="inner-shop-area">
                <div class="container">
                    <div class="row justify-content-center">
                        <!-- <div class="col-xl-3 col-lg-4 col-md-8 col-sm-8"> -->
                            <!-- <aside class="shop-sidebar">
                                <div class="widget">
                                    <h4 class="sidebar-title">Filter by Price</h4>
                                    <div class="price_filter">
                                        <div id="slider-range"></div>
                                        <div class="price_slider_amount">
                                            <span>Price :</span>
                                            <input type="text" id="amount" name="price" placeholder="Add Your Price" />
                                            <input type="submit" class="btn" value="Filter">
                                        </div>
                                    </div>
                                </div>
                                <div class="widget">
                                    <h4 class="sidebar-title">CATEGORIES</h4>
                                    <ul class="categories-list list-wrap">
                                        <li><a href="shop.php">MADU <i class="fas fa-angle-double-right"></i></a></li>
                                        <li><a href="shop.php">Habbatusauda <i class="fas fa-angle-double-right"></i></a></li>
                                        <li><a href="shop.php">Minyak <i class="fas fa-angle-double-right"></i></a></li>
                                        <li><a href="shop.php">Omega-3 <i class="fas fa-angle-double-right"></i></a></li>
                                    </ul>
                                </div>
                                <div class="widget">
                                    <h4 class="sidebar-title">LATEST PRODUCTS</h4>
                                    <div class="lp-post-list">
                                        <ul class="lp-post-item list-wrap">
                                            <li>
                                                <div class="lp-post-thumb">
                                                    <a href="shop-details.php"><img src="assets/img/products/home_shop_thumb01.png" alt="img"></a>
                                                </div>
                                                <div class="lp-post-content">
                                                    <ul class="lp-post-rating list-wrap">
                                                        <li>
                                                            <i class="fas fa-star"></i>
                                                            <i class="fas fa-star"></i>
                                                            <i class="fas fa-star"></i>
                                                            <i class="fas fa-star"></i>
                                                            <i class="fas fa-star"></i>
                                                        </li>
                                                    </ul>
                                                    <h4 class="title"><a href="shop-details.php">multi vitamin C</a></h4>
                                                    <span class="price">$29.00</span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="lp-post-thumb">
                                                    <a href="shop-details.php"><img src="assets/img/products/home_shop_thumb02.png" alt="img"></a>
                                                </div>
                                                <div class="lp-post-content">
                                                    <ul class="lp-post-rating list-wrap">
                                                        <li>
                                                            <i class="fas fa-star"></i>
                                                            <i class="fas fa-star"></i>
                                                            <i class="fas fa-star"></i>
                                                            <i class="fas fa-star"></i>
                                                            <i class="fas fa-star"></i>
                                                        </li>
                                                    </ul>
                                                    <h4 class="title"><a href="shop-details.php">B-complex Zinc</a></h4>
                                                    <span class="price">$36.00</span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="lp-post-thumb">
                                                    <a href="shop-details.php"><img src="assets/img/products/home_shop_thumb03.png" alt="img"></a>
                                                </div>
                                                <div class="lp-post-content">
                                                    <ul class="lp-post-rating list-wrap">
                                                        <li>
                                                            <i class="fas fa-star"></i>
                                                            <i class="fas fa-star"></i>
                                                            <i class="fas fa-star"></i>
                                                            <i class="fas fa-star"></i>
                                                            <i class="fas fa-star"></i>
                                                        </li>
                                                    </ul>
                                                    <h4 class="title"><a href="shop-details.php">Protein Powder</a></h4>
                                                    <span class="price">$19.99</span>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="widget">
                                    <h4 class="sidebar-title">Product tags</h4>
                                    <ul class="Product-tag-list list-wrap">
                                        <li><a href="shop.php">Bone Support</a></li>
                                        <li><a href="shop.php">Energy Support</a></li>
                                        <li><a href="shop.php">Hair</a></li>
                                        <li><a href="shop.php">Multivitamins</a></li>
                                        <li><a href="shop.php">Pre-Workout</a></li>
                                        <li><a href="shop.php">Protein</a></li>
                                        <li><a href="shop.php">Skin & Nails</a></li>
                                    </ul>
                                </div>
                            </aside> -->
                        <!-- </div> -->
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 shop-sidebar-pad order-first">
                            <div class="shop-top-wrap">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="shop-top-left">
                                            <!-- <p class="woocommerce-result-count shop-show-result">Showing 1-6 of 18 results</p> -->
                                        </div>
                                    </div>
                                    <!-- <div class="col-md-6">
                                        <div class="shop-top-right selection">
                                            <form class="woocommerce-ordering mb-0" method="get">
                                                <select id="shortBy filter" name="jenis" class="orderby form-select" aria-label="Shop order">
                                                    <option value="filter" selected="selected">Filter</option>
                                                    <option value="madu">Madu</option>
                                                    <option value="habbatusauda">Habbatusauda</option>
                                                    <option value="fermentasi">Fermentasi</option>
                                                    <option value="minyak">Minyak</option>
                                                    <option value="omega-3">Omega-3</option>
                                                    <option value="Kurma">Kurma</option>
                                                    <option value="Lain-lain">Lain-lain</option>
                                                    <option value="price">Harga dari murah ke mahal</option>
                                                    <option value="price-desc">Harga dari mahal ke murah</option>
                                                </select>
                                                <button class="btn btn-primary " name="filter" type="submit">Filter</button>
                                            </form>
                                        </div>
                                    </div> -->
                                </div>
                            </div>
                            <div class="suxnix-shop-product-main">
                                
                                <div class="row">
                            <!-- pagiation -->
                            <!-- konfigurasi -->
                            <?php
                             $jumlahdataperhalaman = 6;
                             $jumlahdata = count(query("SELECT * FROM produk"));
                             $jumlahhalaman = ceil($jumlahdata / $jumlahdataperhalaman);
                             $halamanaktif = ( isset($_GET['halaman']) ? $_GET['halaman'] : 1);

                             $awaldata = ($jumlahdataperhalaman * $halamanaktif) - $jumlahdataperhalaman;
                                
                            $query = "SELECT * FROM produk LIMIT $awaldata, $jumlahdataperhalaman";
                        $result_query = mysqli_query($koneksi, $query);
                        
                        if (!$result_query) {
                            die("Gagal: " . mysqli_error($koneksi));
                        } else {
                            $looping_shop_area = true; // Variabel untuk menandai apakah masih dalam area yang ingin di-loop
                            while($row = mysqli_fetch_assoc($result_query)) {
                                // Cek apakah masih dalam area yang ingin di-loop
                                if ($looping_shop_area) {
                        ?>
                                    <div class="col-xl-4 col-lg-6 col-md-6">
                                        <div class="home-shop-item inner-shop-item">
                                            <div class="home-shop-thumb">
                                                <a href="shop-details.php?prod_id=<?php echo $row['prod_id']; ?>">
                                                    <img src="foto_produk/<?php echo $row['foto_produk']; ?>" alt="<?php echo $row['nama_produk'] ?>">
                                                </a>
                                            </div>
                                            <div class="home-shop-content">
                                                <div class="shop-item-cat"><a href="#"><?php echo $row['jenis_produk'] ?></a></div>
                                                <h4 class="title"><a href="shop-details.php?prod_id=<?php echo $row['prod_id']; ?>"><?php echo $row['nama_produk'] ?></a></h4>
                                                <span class="home-shop-price">Rp <?php echo $row['harga_produk'] ?></span>
                                                <div class="home-shop-rating">
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star-half-alt"></i>
                                                    <span class="total-rating">(20)</span>
                                                </div>
                                                <div class="shop-content-bottom">
                                                    <!-- <a href="#" class="cart"><i class="flaticon-shopping-cart-1"></i></a> -->
                                                    <a href="shop-details.php?prod_id=<?=  $row['prod_id'] ?>" class="btn btn-two">Buy Now</a>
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
                        <!-- Pagiation atau Halaman produk  -->
                                 <div class="pagination-wrap">
                                <ul class="list-wrap">
                                    
                                    
                                    

                                    <?php for ($i = 1; $i <= $jumlahdataperhalaman; $i++): ?>
                                        <!-- <li class="prv-next">
                                            <a href="blog.php"><i class="fas fa-angle-double-left"></i></a>
                                        </li> -->
                                        <?php if( $i == $halamanaktif) : ?>
                                        <li><a style=" background-color:green;" href="?halaman=<?= $i ?> "><?= $i ?></a></li>
                                        <?php else : ?>
                                            <li><a  href="?halaman=<?= $i ?> "><?= $i ?></a></li>
                                        <!-- <li class="prv-right">
                                            <a href="blog.php"><i class="fas fa-angle-double-right"></i></a>
                                        </li> -->
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                </ul>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </main>
        <!-- main-area-end -->

        <?php 
   require_once 'footer.php';
   ?>