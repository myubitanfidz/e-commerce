<?php 
session_start();
require 'php/auth.php';
require 'php/conn.php';
require_once 'header.php';

?>

        <!-- main-area -->
        <main class="main-area fix">

            <!-- breadcrumb-area -->
            <section class="breadcrumb-area breadcrumb-bg">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-xl-10">
                            <div class="breadcrumb-content text-center">
                                <h2 class="title">Our Blog</h2>
                                <nav aria-label="Breadcrumbs" class="breadcrumb-trail">
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item trail-item trail-begin">
                                            <a href="index.php"><span>Home</span></a>
                                        </li>
                                        <li class="breadcrumb-item trail-item trail-end"><span>Our Blog</span></li>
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

            <!-- blog-area -->
            <section class="blog-area pt-120 pb-120">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="blog--post--item mb-40">
                                <div class="blog--post--thumb">
                                    <a href="blog-details.php"><img src="assets/img/blog/inner_blog_thumb01.jpg" alt="img"></a>
                                </div>
                                <div class="blog--post--content">
                                    <div class="blog--tag">
                                        <a href="#">Business</a>
                                    </div>
                                    <h2 class="blog--post--title"><a href="blog-details.php">Lorem ipsum dolor sit amet consecte cing elit sed do eiusmod tempor.</a></h2>
                                    <div class="blog--post--meta mb-20">
                                        <ul class="list-wrap">
                                            <li><span><i class="far fa-eye"></i>232 Views</span></li>
                                            <li><a href="#"><i class="far fa-comments"></i>35 Comments</a></li>
                                            <li><span><i class="far fa-calendar-alt"></i>29th July 2022</span></li>
                                        </ul>
                                    </div>
                                    <div class="post-text">
                                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore.</p>
                                    </div>
                                    <div class="blog--post--bottom">
                                        <div class="blog--post--avatar">
                                            <div class="blog--avatar--img">
                                                <img src="assets/img/blog/b_avatar.png" alt="img">
                                            </div>
                                            <div class="blog--avatar--info">
                                                <p>by <a href="#">Savannah</a></p>
                                            </div>
                                        </div>
                                        <div class="blog--read--more">
                                            <a href="blog-details.php"><i class="fas fa-arrow-right"></i>Read More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="blog--post--item mb-40">
                                <div class="blog--post--thumb position-relative">
                                    <a href="blog-details.php"><img src="assets/img/blog/inner_blog_thumb02.jpg" alt="img"></a>
                                    <a href="https://www.youtube.com/watch?v=vkNcyKbRgqY" class="video--icon popup-video">
                                        <i class="fas fa-play"></i></a>
                                </div>
                                <div class="blog--post--content">
                                    <div class="blog--tag">
                                        <a href="#">Business</a>
                                    </div>
                                    <h2 class="blog--post--title"><a href="blog-details.php">Adipisicing elit sed do eiusmod tempor incididunt ut labore et dolore.</a></h2>
                                    <div class="blog--post--meta mb-20">
                                        <ul class="list-wrap">
                                            <li><span><i class="far fa-eye"></i>259 Views</span></li>
                                            <li><a href="#"><i class="far fa-comments"></i>25 Comments</a></li>
                                            <li><span><i class="far fa-calendar-alt"></i>24th July 2022</span></li>
                                        </ul>
                                    </div>
                                    <div class="post-text">
                                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore.</p>
                                    </div>
                                    <div class="blog--post--bottom">
                                        <div class="blog--post--avatar">
                                            <div class="blog--avatar--img">
                                                <img src="assets/img/blog/b_avatar.png" alt="img">
                                            </div>
                                            <div class="blog--avatar--info">
                                                <p>by <a href="#">Mackenzie</a></p>
                                            </div>
                                        </div>
                                        <div class="blog--read--more">
                                            <a href="blog-details.php"><i class="fas fa-arrow-right"></i>Read More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="blog--post--item mb-40">
                                <div class="blog--post--thumb blog-thumb-active">
                                    <div class="slide-post">
                                        <img src="assets/img/blog/inner_blog_thumb03.jpg" alt="">
                                    </div>
                                    <div class="slide-post">
                                        <img src="assets/img/blog/inner_blog_thumb01.jpg" alt="">
                                    </div>
                                    <div class="slide-post">
                                        <img src="assets/img/blog/inner_blog_thumb02.jpg" alt="">
                                    </div>
                                </div>
                                <div class="blog--post--content">
                                    <div class="blog--tag">
                                        <a href="#">Business</a>
                                    </div>
                                    <h2 class="blog--post--title"><a href="blog-details.php">Magna aliqua Ut enim ad minim venia mola quis nostrud exercitation ullamco</a></h2>
                                    <div class="blog--post--meta mb-20">
                                        <ul class="list-wrap">
                                            <li><span><i class="far fa-eye"></i>800 Views</span></li>
                                            <li><a href="#"><i class="far fa-comments"></i>51 Comments</a></li>
                                            <li><span><i class="far fa-calendar-alt"></i>19th July 2022</span></li>
                                        </ul>
                                    </div>
                                    <div class="post-text">
                                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore.</p>
                                    </div>
                                    <div class="blog--post--bottom">
                                        <div class="blog--post--avatar">
                                            <div class="blog--avatar--img">
                                                <img src="assets/img/blog/b_avatar.png" alt="img">
                                            </div>
                                            <div class="blog--avatar--info">
                                                <p>by <a href="#">Autumn</a></p>
                                            </div>
                                        </div>
                                        <div class="blog--read--more">
                                            <a href="blog-details.php"><i class="fas fa-arrow-right"></i>Read More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="blog--post--item mb-40">
                                <div class="blog--post--thumb ratio ratio-16x9">
                                    <iframe src="https://w.soundcloud.com/player/?url=https%3A//api.soundcloud.com/tracks/645155892&color=%23FAA432&auto_play=false&hide_related=false&show_comments=true&show_user=true&show_reposts=false&show_teaser=true&visual=true" allowfullscreen></iframe>
                                </div>
                                <div class="blog--post--content">
                                    <div class="blog--tag">
                                        <a href="#">Business</a>
                                    </div>
                                    <h2 class="blog--post--title"><a href="blog-details.php">Laboris nisi ut aliquip ex ea commodo consequat, Duis aute irure dolor.</a></h2>
                                    <div class="blog--post--meta mb-20">
                                        <ul class="list-wrap">
                                            <li><span><i class="far fa-eye"></i>232 Views</span></li>
                                            <li><a href="#"><i class="far fa-comments"></i>35 Comments</a></li>
                                            <li><span><i class="far fa-calendar-alt"></i>24th July 2022</span></li>
                                        </ul>
                                    </div>
                                    <div class="post-text">
                                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore.</p>
                                    </div>
                                    <div class="blog--post--bottom">
                                        <div class="blog--post--avatar">
                                            <div class="blog--avatar--img">
                                                <img src="assets/img/blog/b_avatar.png" alt="img">
                                            </div>
                                            <div class="blog--avatar--info">
                                                <p>by <a href="#">Valentina</a></p>
                                            </div>
                                        </div>
                                        <div class="blog--read--more">
                                            <a href="blog-details.php"><i class="fas fa-arrow-right"></i>Read More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="blog--post--item mb-40">
                                <div class="blog--post--content">
                                    <div class="blog--tag">
                                        <a href="#">Business</a>
                                    </div>
                                    <h2 class="blog--post--title"><a href="blog-details.php">In reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</a></h2>
                                    <div class="blog--post--meta mb-20">
                                        <ul class="list-wrap">
                                            <li><span><i class="far fa-eye"></i>232 Views</span></li>
                                            <li><a href="#"><i class="far fa-comments"></i>35 Comments</a></li>
                                            <li><span><i class="far fa-calendar-alt"></i>10th March 2022</span></li>
                                        </ul>
                                    </div>
                                    <div class="post-text">
                                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore.</p>
                                    </div>
                                    <div class="blog--post--bottom">
                                        <div class="blog--post--avatar">
                                            <div class="blog--avatar--img">
                                                <img src="assets/img/blog/b_avatar.png" alt="img">
                                            </div>
                                            <div class="blog--avatar--info">
                                                <p>by <a href="#">Savannah</a></p>
                                            </div>
                                        </div>
                                        <div class="blog--read--more">
                                            <a href="blog-details.php"><i class="fas fa-arrow-right"></i>Read More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="blog--post--item mb-40">
                                <div class="blog--post--content quote-post" data-background="assets/img/blog/bsingle_post_bg.jpg">
                                    <div class="quote-icon">
                                        <img src="assets/img/icons/blockquote.png" alt="">
                                    </div>
                                    <div class="fix">
                                        <h2 class="blog--post--title"><a href="blog-details.php">Excepteur sint occaecat cupida tat non proident sunt in.</a></h2>
                                        <div class="blog--post--meta">
                                            <ul class="list-wrap">
                                                <li><span><i class="far fa-eye"></i>232 Views</span></li>
                                                <li><a href="#"><i class="far fa-comments"></i>35 Comments</a></li>
                                                <li><span><i class="far fa-calendar-alt"></i>24th July 2022</span></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="blog--post--item mb-40">
                                <div class="blog--post--content post-bg" data-background="assets/img/blog/bsingle_post_bg02.jpg">
                                    <div class="blog--tag">
                                        <a href="#">Businese</a>
                                    </div>
                                    <h2 class="blog--post--title"><a href="blog-details.php">Culpa qui officia deserunt mollit anim id est laborum. Sed ut perspiciatis</a></h2>
                                    <div class="blog--post--meta">
                                        <ul class="list-wrap">
                                            <li><span><i class="far fa-eye"></i>232 Views</span></li>
                                            <li><a href="#"><i class="far fa-comments"></i>35 Comments</a></li>
                                            <li><span><i class="far fa-calendar-alt"></i>24th July 2022</span></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="pagination-wrap">
                                <ul class="list-wrap">
                                    <li class="prv-next">
                                        <a href="blog.php"><i class="fas fa-angle-double-left"></i></a>
                                    </li>
                                    <li><a href="blog.php">1</a></li>
                                    <li><a href="blog.php" class="current">2</a></li>
                                    <li><a href="blog.php">3</a></li>
                                    <li><a href="blog.php">...</a></li>
                                    <li><a href="blog.php">10</a></li>
                                    <li class="prv-right">
                                        <a href="blog.php"><i class="fas fa-angle-double-right"></i></a>
                                    </li>
                                </ul>
                            </div> -->
                        </div>
                        <div class="col-lg-4 col-md-7">
                            <aside class="blog-sidebar pl-20">
                                <div class="widget mb-40">
                                    <div class="sidebar-title mb-25">
                                        <h3 class="title">About Me</h3>
                                    </div>
                                    <div class="blog-about text-center">
                                        <div class="blog-avatar-img mb-25">
                                            <img src="assets/img/blog/me.png" alt="img">
                                        </div>
                                        <div class="b-about-content mb-20">
                                            <h4>Rosalina D. Willaimson</h4>
                                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit sed do eiusmod tempor incididunt ut labore ullamco aliquip commodo.</p>
                                        </div>
                                        <div class="b-about-social">
                                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                                            <a href="#"><i class="fab fa-twitter"></i></a>
                                            <a href="#"><i class="fab fa-pinterest"></i></a>
                                            <a href="#"><i class="fab fa-behance"></i></a>
                                            <a href="#"><i class="fab fa-youtube"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="widget mb-40">
                                    <div class="sidebar-title mb-25">
                                        <h3 class="title">Search Objects</h3>
                                    </div>
                                    <div class="sidebar-search-form position-relative">
                                        <form action="#">
                                            <input type="text" placeholder="Search your keyword...">
                                            <button><i class="fas fa-search"></i></button>
                                        </form>
                                    </div>
                                </div>
                                <div class="widget mb-40">
                                    <div class="sidebar-title mb-25">
                                        <h3 class="title">Popular Feeds</h3>
                                    </div>
                                    <div class="rc-post">
                                        <div class="rc-post-thumb">
                                            <a href="#"><img src="assets/img/blog/insta_post02.jpg" alt="img"></a>
                                        </div>
                                        <div class="rc-post-content">
                                            <h5><a href="blog-details.php">Lorem ipsum dolor sit cing elit do.</a></h5>
                                            <div class="rc-post-date">
                                                <span><i class="far fa-calendar-alt"></i>24th March 2022</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="rc-post">
                                        <div class="rc-post-thumb">
                                            <a href="#"><img src="assets/img/blog/insta_post03.jpg" alt="img"></a>
                                        </div>
                                        <div class="rc-post-content">
                                            <h5><a href="blog-details.php">In reprehenderit in velit esse.</a></h5>
                                            <div class="rc-post-date">
                                                <span><i class="far fa-calendar-alt"></i>24th March 2022</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="rc-post">
                                        <div class="rc-post-thumb">
                                            <a href="#"><img src="assets/img/blog/insta_post04.jpg" alt="img"></a>
                                        </div>
                                        <div class="rc-post-content">
                                            <h5><a href="blog-details.php">Magna aliqua Ut enim ad venia.</a></h5>
                                            <div class="rc-post-date">
                                                <span><i class="far fa-calendar-alt"></i>24th March 2022</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="rc-post">
                                        <div class="rc-post-thumb">
                                            <a href="#"><img src="assets/img/blog/insta_post05.jpg" alt="img"></a>
                                        </div>
                                        <div class="rc-post-content">
                                            <h5><a href="blog-details.php">Excepteur sint ocat lamnu in tatu.</a></h5>
                                            <div class="rc-post-date">
                                                <span><i class="far fa-calendar-alt"></i>24th March 2022</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="widget mb-40">
                                    <div class="sidebar-title mb-25">
                                        <h3 class="title">Categories</h3>
                                    </div>
                                    <div class="sidebar-cat">
                                        <ul class="list-wrap">
                                            <li><a href="#">Business <span>26</span></a></li>
                                            <li><a href="#">Consultant <span>30</span></a></li>
                                            <li><a href="#">Creative <span>71</span></a></li>
                                            <li><a href="#">UI/UX <span>56</span></a></li>
                                            <li><a href="#">Technology <span>60</span></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="widget mb-40">
                                    <div class="sidebar-title mb-25">
                                        <h3 class="title">Never Miss News</h3>
                                    </div>
                                    <div class="sidebar-social">
                                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                                        <a href="#"><i class="fab fa-twitter"></i></a>
                                        <a href="#"><i class="fab fa-behance"></i></a>
                                        <a href="#"><i class="fab fa-youtube"></i></a>
                                        <a href="#"><i class="fab fa-pinterest-p"></i></a>
                                    </div>
                                </div>
                                <div class="widget mb-40">
                                    <div class="sidebar-title mb-25">
                                        <h3 class="title">Twitter Feeds</h3>
                                    </div>
                                    <div class="twitter-post">
                                        <ul class="list-wrap">
                                            <li>
                                                <div class="twitter-icon">
                                                    <i class="fab fa-twitter"></i>
                                                </div>
                                                <div class="twitter-content fix">
                                                    <p>Rescue - #Gutenberg ready @ wordpress
                                                        Theme for Creative Bloggers available on
                                                        @ ThemeForest <a href="#">https://t.co/2r1POjOjgV</a> C…
                                                        <a href="#">https://t.co/rDAnPyClu1</a>
                                                    </p>
                                                    <div class="twitter-post-date">
                                                        <span>November 25, 2022</span>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="twitter-icon">
                                                    <i class="fab fa-twitter"></i>
                                                </div>
                                                <div class="twitter-content fix">
                                                    <p>Rescue - #Gutenberg ready @ wordpress
                                                        Theme for Creative Bloggers available on
                                                        @ ThemeForest <a href="#">https://t.co/2r1POjOjgV</a> C…
                                                        <a href="#">https://t.co/rDAnPyClu1</a>
                                                    </p>
                                                    <div class="twitter-post-date">
                                                        <span>November 29, 2022</span>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="twitter-icon">
                                                    <i class="fab fa-twitter"></i>
                                                </div>
                                                <div class="twitter-content fix">
                                                    <p>Rescue - #Gutenberg ready @ wordpress
                                                        Theme for Creative Bloggers available on
                                                        @ ThemeForest <a href="#">https://t.co/2r1POjOjgV</a> C…
                                                        <a href="#">https://t.co/rDAnPyClu1</a>
                                                    </p>
                                                    <div class="twitter-post-date">
                                                        <span>December 05, 2022</span>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="widget mb-40">
                                    <div class="sidebar-title mb-25">
                                        <h3 class="title">Instagram Feeds</h3>
                                    </div>
                                    <div class="sidebar-insta-post">
                                        <ul class="list-wrap">
                                            <li>
                                                <a href="#"><img src="assets/img/blog/insta_post01.jpg" alt="img"></a>
                                            </li>
                                            <li>
                                                <a href="#"><img src="assets/img/blog/insta_post02.jpg" alt="img"></a>
                                            </li>
                                            <li>
                                                <a href="#"><img src="assets/img/blog/insta_post03.jpg" alt="img"></a>
                                            </li>
                                            <li>
                                                <a href="#"><img src="assets/img/blog/insta_post04.jpg" alt="img"></a>
                                            </li>
                                            <li>
                                                <a href="#"><img src="assets/img/blog/insta_post05.jpg" alt="img"></a>
                                            </li>
                                            <li>
                                                <a href="#"><img src="assets/img/blog/insta_post06.jpg" alt="img"></a>
                                            </li>
                                            <li>
                                                <a href="#"><img src="assets/img/blog/insta_post07.jpg" alt="img"></a>
                                            </li>
                                            <li>
                                                <a href="#"><img src="assets/img/blog/insta_post08.jpg" alt="img"></a>
                                            </li>
                                            <li>
                                                <a href="#"><img src="assets/img/blog/insta_post09.jpg" alt="img"></a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="widget mb-40">
                                    <div class="sidebar-title mb-25">
                                        <h3 class="title">Popular Tags</h3>
                                    </div>
                                    <div class="widget-tag">
                                        <ul class="list-wrap">
                                            <li><a href="#">Popular</a></li>
                                            <li><a href="#">desgin</a></li>
                                            <li><a href="#">ux</a></li>
                                            <li><a href="#">usability</a></li>
                                            <li><a href="#">develop</a></li>
                                            <li><a href="#">icon</a></li>
                                            <li><a href="#">business</a></li>
                                            <li><a href="#">kit</a></li>
                                            <li><a href="#">consult</a></li>
                                            <li><a href="#">mouse</a></li>
                                            <li><a href="#">tech</a></li>
                                            <li><a href="#">keyboard</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="banner-widget">
                                    <div class="sidebar-banner">
                                        <a href="#">
                                            <img src="assets/img/blog/banner.jpg" alt="img">
                                        </a>
                                    </div>
                                </div>
                            </aside>
                        </div>
                    </div>
                </div>
            </section>
            <!-- blog-area-end -->

        </main>
        <!-- main-area-end -->

        <?php 
   require_once 'footer.php';
   ?>