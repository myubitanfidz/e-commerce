<?php 
session_start();

require 'php/auth.php';
require 'php/conn.php';
require_once 'header.php';

// ngambil id 
$prod_id = isset($_GET['prod_id']) ? $_GET['prod_id'] : '';

?>

<!-- main-area -->
<main class="main-area fix">

    <!-- breadcrumb-area -->
    <section class="breadcrumb-area breadcrumb-bg">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-10">
                    <div class="breadcrumb-content text-center">
                        <h2 class="title">Shop Details</h2>
                        <nav aria-label="Breadcrumbs" class="breadcrumb-trail">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item trail-item trail-begin">
                                    <a href="index.php"><span>Home</span></a>
                                </li>
                                <li class="breadcrumb-item trail-item trail-end"><span>Shop Details</span></li>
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

    <!-- shop-details-area -->
    <?php 
    
    $query = "SELECT * FROM `produk` WHERE `prod_id` = '$prod_id'";
    $result = mysqli_query($koneksi, $query);

    if(!$result){
        die(mysqli_error($koneksi));
    } else {
        $row = mysqli_fetch_assoc($result);
    }


    
    
    ?>
    <section class="inner-shop-details-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="inner-shop-details-flex-wrap">
                        <div class="inner-shop-details-img-wrap">
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane show active" id="item-one" role="tabpanel" aria-labelledby="item-one-tab">
                                <div class="inner-shop-details-img">
                                    <a href="shop-details.php?prod_id=<?php echo $row['prod_id']; ?>">
                                        <img src="foto_produk/<?php echo $row['foto_produk']; ?>" alt="<?php echo $row['nama_produk']; ?>">
                                    </a>
                                </div>

    
                                </div>
                            </div>
                        </div>
                        <div class="inner-shop-details-nav-wrap">
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a href="#" class="nav-link active" id="item-one-tab" data-bs-toggle="tab" data-bs-target="#item-one" role="tab" aria-controls="item-one" aria-selected="true"><img src="" alt=""></a>
                                </li>
                                
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="inner-shop-details-content">
                        <h4 class="title"><?php echo $row['nama_produk'] ?></h4>
                        <div class="inner-shop-details-meta">
                            <ul class="list-wrap">
                                <li>Brands : <a href="shop.php">Waroeng Sehat</a></li>
                                <li class="inner-shop-details-review">
                                    <div class="rating">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <span>(4.5)</span>
                                </li>
                                <li>ID : <span><?php echo $row['prod_id'] ?></span></li>
                            </ul>
                        </div>
                        <div class="inner-shop-details-price">
                            <h2 class="price"><?php echo $row['harga_produk'] ?></h2>
                            <h5 class="stock-status">- IN Stock</h5>
                        </div>
                        <p><?php echo $row['detail_produk'] ?></p>
                         <br>
                         <br>
                         <br>
                         <br>
                        <div class="inner-shop-perched-info">
                            <div class="sd-cart-wrap">
                                <!-- <form action="#">
                                    <div class="quickview-cart-plus-minus">
                                        <input type="text" value="1">
                                    </div>
                                </form> -->
                            </div>
                            <?php
                                    
                                                                    
                                    if(isset($_SESSION['username']) && $_SESSION['username'] == 'admin') {
                                        // Jika username adalah 'admin', tampilkan kedua tombol
                                    ?>
                                        <a href="form-beli.php?prod_id=<?= $row['prod_id']; ?>" class="btn ">Buy Now</a>
                                        <a href="update-produk.php?prod_id=<?= $row['prod_id']; ?>" class="btn ">Update Produk</a>
                                    <?php  
                                    } else {
                                        // Jika bukan 'admin', tampilkan tombol Buy Now saja
                                    ?>
                                        <a href="form-beli.php?prod_id=<?= $row['prod_id']; ?>" class="btn btn-two">Buy Now</a>
                                    <?php
                                    }
                                    ?>
                            <!-- <a href="#" class="cart-btn">add to cart</a>
                            <a href="shop-details.php" class="wishlist-btn" data-bs-toggle="tooltip" data-bs-placement="top" title="Wishlist"><i class="far fa-heart"></i></a> -->
                        </div>
                        <div class="inner-shop-details-bottom">
                            <!-- <span><span>Tag : <a href="#">Natural Vitamin</a></span></span>
                            <span>
                                <span>Categories :
                                <a href="#">Vitamin</a>
                                <a href="#">Protein</a>
                                <a href="#">Capsule</a>
                                <a href="#">Powder</a></span>
                            </span> -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="product-desc-wrap">
                        <ul class="nav nav-tabs" id="myTabTwo" role="tablist">
                            <li class="nav-item">
                                <a href="#" class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" role="tab" aria-controls="description" aria-selected="true">Description</a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link" id="information-tab" data-bs-toggle="tab" data-bs-target="#information" role="tab" aria-controls="information" aria-selected="false">Additional information</a>
                            </li>
                            <!-- <li class="nav-item">
                                <a href="#" class="nav-link" id="review-tab" data-bs-toggle="tab" data-bs-target="#review" role="tab" aria-controls="review" aria-selected="false">Reviews (3)</a>
                            </li> -->
                        </ul>
                        <div class="tab-content" id="myTabContentTwo">
                            <div class="tab-pane fade show active" id="description" role="tabpanel"
                                aria-labelledby="description-tab">
                                <div class="product-desc-content">
                                    <p><?php echo $row['deskripsi_produk'] ?></p>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="information" role="tabpanel" aria-labelledby="information-tab">
                                <div class="product-desc-content">
                                    <p><?php echo $row['detail_tambahan'] ?></p>
                                        
                                </div>
                            </div>
                            <!-- <div class="tab-pane fade" id="review" role="tabpanel" aria-labelledby="review-tab"> -->
                                <!-- <div class="product-desc-content"> -->
                                    <!-- <div class="reviews-comment"> -->
                                        <!-- Your review comments here -->
                                    <!-- </div> -->
                                    <!-- <div class="add-review"> -->
                                        <!-- Your add review form here -->
                                    <!-- </div>
                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- shop-details-area-end -->

    <!-- related-products -->
    <div class="related-products-area pb-120">
        <div class="container">
            <div class="related-products-wrap">
                <h2 class="title">Related Products</h2>
                <div class="row related-product-active">
                    <?php 
                    // Query untuk mendapatkan produk terkait
                    $related_query = "SELECT * FROM `produk` WHERE `prod_id` != '{$row['prod_id']}' ORDER BY RAND() LIMIT 4";
                    $related_result = mysqli_query($koneksi, $related_query);

                    if ($related_result) {
                        while ($related_row = mysqli_fetch_assoc($related_result)) {
                    ?>
                    <div class="col-xl-3">
                        <div class="home-shop-item">
                            <div class="home-shop-thumb">
                                <a href="shop-details.php?prod_id=<?= $related_row['prod_id']; ?>">
                                    <img src="foto_produk/<?= $related_row['foto_produk']; ?>" alt="img">
                                </a>
                            </div>
                            <div class="home-shop-content">
                                <h4 class="title"><a href="shop-details.php?prod_id=<?= $related_row['prod_id']; ?>"><?php echo $related_row['nama_produk']; ?></a></h4>
                                <span class="home-shop-price"><?php echo $related_row['harga_produk']; ?></span>
                                <div class="home-shop-rating">
                                    <!-- Your rating stars here -->
                                </div>
                                <div class="shop-content-bottom">
                                    <!-- Add to cart and Buy now buttons here -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php 
                            }
                        }
                    ?>
                </div>
            </div>
        </div>
    </div>
    <!-- related-products-end -->

</main>
<!-- main-area-end -->


<?php 
   require_once 'footer.php';
   ?>
