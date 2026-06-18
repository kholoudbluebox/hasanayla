<?php include 'header.php'; ?>
    <!-- Header Area End Here -->
    <!-- Slider/Intro Section Start -->
    <div class="intro11-slider-wrap section-2 mrl-50">
        <div class="intro11-slider swiper-container">
<div class="swiper-wrapper">



    <div class="intro11-section swiper-slide slide-4 slide-bg-2 bg-position">
        <div class="intro11-content-2 text-center">
            <h1 class="different-title"><?php echo t('Welcome'); ?></h1>
            <h2 class="title"><?php echo t('To Our Store'); ?></h2>
            <a href="product-details.html" class="btn flosun-button secondary-btn theme-color rounded-0">
                <?php echo t('Shop Now'); ?>
            </a>
        </div>
    </div>

    <div class="intro11-section swiper-slide slide-3 slide-bg-2 bg-position">
        <div class="intro11-content text-left">
            <h3 class="title-slider text-uppercase"><?php echo t('Daily Essentials'); ?></h3>
            <h2 class="title"><?php echo t('Everything You Need <br> For Your Home'); ?></h2>
            <p class="desc-content">
                <?php echo t('Shop groceries, beverages, household supplies, and everyday essentials at competitive prices with fast and reliable delivery.'); ?>
            </p>
            <a href="product-details.html" class="btn flosun-button secondary-btn rounded-0">
                <?php echo t('Shop Now'); ?>
            </a>
        </div>
    </div>
</div>
            <!-- Slider Navigation -->
            <div class="home1-slider-prev swiper-button-prev main-slider-nav"><i class="lnr lnr-arrow-left"></i></div>
            <div class="home1-slider-next swiper-button-next main-slider-nav"><i class="lnr lnr-arrow-right"></i></div>
            <!-- Slider pagination -->
            <div class="swiper-pagination"></div>
        </div>
    </div>
    <!-- Slider/Intro Section End -->
<div class="banner-area mt-30">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
    <div class="single-banner hover-style mb-30">
        <div class="banner-img">
<a href="category-code.php?id=115">
                        <img src="assets/images/banner/6.avif" alt="Special Banner">

                <div class="overlay-1"></div>

                <div class="banner-title">
الصفقات                </div>
            </a>
        </div>
    </div>
</div>
            <?php
$main_categories_sql = "SELECT id, name, image 
FROM categories 
WHERE (parent_id IS NULL OR parent_id = 0) 
AND id != 115 
ORDER BY id ASC";
            $main_categories_result = mysqli_query($conn, $main_categories_sql);

            if ($main_categories_result && mysqli_num_rows($main_categories_result) > 0):
                while ($category = mysqli_fetch_assoc($main_categories_result)):
                    $category_id = (int) $category['id'];
                    $category_name = htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8');
                    $category_image = !empty($category['image'])
                        ? IMG . $category['image']
                        : 'assets/images/category/balloon.gif';
            ?>
            <div class="col-lg-2 col-md-4 col-sm-4 col-6">
                <div class="single-banner hover-style mb-30">
                    <div class="banner-img">
                        <a href="shop-fullwidth.php?id=<?php echo $category_id; ?>">
                            <img src="<?php echo htmlspecialchars($category_image, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo $category_name; ?>" onerror="this.src='assets/images/category/balloon.gif'; this.onerror=null;">
                            <div class="overlay-1"></div>
                            <div class="banner-title"><?php echo $category_name; ?></div>
                        </a>
                    </div>
                </div>
            </div>
            <?php
                endwhile;
            endif;
            ?>
        </div>
    </div>
</div>
<style>
    .banner-img{
    position: relative;
    overflow: hidden;
    border-radius: 10px;
}

.banner-img img{
    width: 100%;
    height: 180px;
    object-fit: cover;
}

.banner-title{
    position: absolute;
    bottom: 10px;
    right: 10px;
    left: 10px;
    color: #fff;
    font-size: 15px;
    font-weight: 700;
    text-align: center;
    z-index: 2;
    text-shadow: 0 2px 8px rgba(0,0,0,.7);
}
</style>
    <!-- Product Countdown Area Start Here -->
<div class="product-countdown-area product-countdown-style pb-text-4" id="weekly_offer">
    <div class="container custom-area">

        <!-- Section Title -->
        <div class="row">
            <div class="col-12 col-custom">
                <div class="section-title text-center">
                    <h3 class="section-title-3" data-translate="weekly_offer">
                        <?php echo t('weekly_offer'); ?>
                    </h3>
                </div>
            </div>
        </div>

        <!-- Countdown -->
        <div class="row">
            <div class="col-12 col-custom">
                <div class="countdown-area">
                    <div class="countdown-wrapper d-flex justify-content-center"
                         data-countdown="2026/6/15">
                    </div>
                </div>
            </div>
        </div>

        <!-- Products -->
        <div class="row product-row">
            <div class="col-12 col-custom">
                <div class="item-carousel-2 swiper-container anime-element-multi product-area">
                    <div class="swiper-wrapper">

                        <?php
                        $sql = "SELECT p.*, c.name as category_name,
                                (SELECT id FROM categories WHERE id = c.parent_id) as main_category_id,
                                (SELECT name FROM categories WHERE id = c.parent_id) as main_category_name
                                FROM products p
                                LEFT JOIN categories c ON p.category_id = c.id
                                WHERE p.is_weekly_offer = 1";

                        $result = $conn->query($sql);

                        if ($result && $result->num_rows > 0) {
                            while ($product = $result->fetch_assoc()) {
                        ?>
                                <div class="single-item swiper-slide">

                                    <div class="single-product position-relative mb-30">

                                        <!-- Product Image -->
                                        <div class="product-image">
                                            <a class="d-block"
                                               href="product-details.php?id=<?php echo $product['id']; ?>">

                                                <img src="<?php echo IMG . $product['main_image']; ?>"
                                                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                                                     class="product-image-1 w-100"
                                                     onerror="this.src='assets/images/product/small-size/2.avif'; this.onerror=null;">

                                            </a>

                                            <!-- Sale Badge -->
                                            <span class="onsale">
                                                <?php echo t('offer'); ?>
                                            </span>

                                            <!-- Wishlist -->
                                            <button type="button"
                                                    class="favourite-btn position-absolute"
                                                    data-product-id="<?php echo $product['id']; ?>"
                                                    title="<?php echo t('add_to_favourites'); ?>"
                                                    style="top:15px;right:15px;background:rgba(255,255,255,.95);border:1px solid rgba(0,0,0,.1);border-radius:50%;width:44px;height:44px;display:flex;align-items:center;justify-content:center;cursor:pointer;z-index:10;box-shadow:0 2px 8px rgba(0,0,0,.15);padding:0;">

                                                <i class="fa fa-heart-o"
                                                   style="font-size:16px;color:#666;"></i>
                                            </button>
                                        </div>

                                        <!-- Product Content -->
                                        <div class="product-content">

                                            <div class="product-title">
                                                <h4 class="title-2">
                                                    <a href="product-details.php?id=<?php echo $product['id']; ?>">
                                                        <?php echo htmlspecialchars($product['name']); ?>
                                                    </a>
                                                </h4>
                                            </div>

                                            <div class="price-box">
                                                <span class="regular-price">
                                                    <?php echo number_format($product['price'], 2); ?> JD
                                                </span>
                                            </div>

                                            <a href="product-details.php?id=<?php echo $product['id']; ?>"
                                               class="btn product-cart">
                                                <?php echo t('view_details'); ?>
                                            </a>

                                        </div>

                                    </div>

                                </div>
                        <?php
                            }
                        }
                        ?>

                    </div>

                    <!-- Pagination -->
                    <div class="swiper-pagination default-pagination"></div>

                </div>

                <!-- Navigation -->
                <button class="carousel-nav-btn carousel-nav-prev" aria-label="Previous slide">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M15 18L9 12L15 6"
                              stroke="currentColor"
                              stroke-width="2"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </button>

                <button class="carousel-nav-btn carousel-nav-next" aria-label="Next slide">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M9 18L15 12L9 6"
                              stroke="currentColor"
                              stroke-width="2"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </button>

            </div>
        </div>

    </div>
</div>
<!-- Product Countdown Area End Here -->
    
    
    <!--Product Area Start-->
    <div class="product-area mt-text-2" id="best_seller" style="position: relative; overflow: visible;">
      <div class="container custom-area-2" style="position: relative; overflow: visible;">
        <div class="row">
          <!--Section Title Start-->
          <div class="col-12 col-custom">
            <div class="section-title text-center mb-30">
              <span class="section-title-1" data-translate="wonderful_gift"><?php echo t('wonderful_gift'); ?></span>
              <h3 class="section-title-3" data-translate="best_sellers"><?php echo t('best_sellers'); ?></h3>
            </div>
          </div>
          <!--Section Title End-->
        </div>
        <div class="row product-row">
          <div class="col-12 col-custom" style="position: relative; overflow: visible;">
            <div class="product-slider swiper-container anime-element-multi" data-carousel="best-sellers">
              <div class="swiper-wrapper">
                
                <?php
               

                // Fetch best seller products
                $sql = "SELECT p.*, c.name as category_name, 
                        (SELECT id FROM categories WHERE id = c.parent_id) as main_category_id, 
                        (SELECT name FROM categories WHERE id = c.parent_id) as main_category_name
                        FROM products p
                        LEFT JOIN categories c ON p.category_id=c.id 
                        WHERE p.is_best_seller=1";

                $result = $conn->query($sql);

                $products = [];
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $products[] = $row;
                    }
                }

                // Loop through products - one product per slide
                foreach ($products as $product) {
                    ?>
                    <div class="single-item swiper-slide">
                        <div class="single-product position-relative mb-30">
                            <div class="product-image">
                                <a class="d-block" href="product-details.php?id=<?php echo $product['id']; ?>">
                                    <img src="<?php echo  IMG. $product['main_image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image-1 w-100" onerror="this.src='assets/images/product/small-size/1.gif'; this.onerror=null;"/>
                                    <!-- <img src="<?php echo  IMG. $product['image2']; ?>" alt="" class="product-image-2 position-absolute w-100" /> -->
                                </a>
                                <button type="button" class="favourite-btn position-absolute" data-product-id="<?php echo $product['id']; ?>" title="<?php echo t('add_to_favourites'); ?>">
                                    <i class="fa fa-heart-o"></i>
                                </button>
                            </div>
                            <div class="product-content">
                                <div class="product-title">
                                    <h4 class="title-2">
                                        <a href="product-details.php?id=<?php echo $product['id']; ?>">
                                            <?php echo $product['name']; ?>
                                        </a>
                                    </h4>
                                </div>
                                
                                <div class="price-box">
                                    <span class="regular-price"><?php echo $product['price']; ?>JD</span>
                                    
                                </div>
                                <!-- <a href="cart.php?id=<?php echo $product['id']; ?>" class="btn product-cart">Add to Cart</a> -->
                            </div>
                        </div>
                    </div>
                    <?php
                }
                ?>

                
              </div>
            </div>
            <!-- Professional Slider Navigation - Outside swiper container -->
            <button class="carousel-nav-btn carousel-nav-prev" aria-label="Previous slide">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </button>
            <button class="carousel-nav-btn carousel-nav-next" aria-label="Next slide">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M9 18L15 12L9 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </button>
          </div>
        </div>
      </div>
    </div>
    <!--Product Area End-->
    <!-- Brand Logo Area Start Here -->
    <div class="brand-logo-area gray-bg pt-no-text pb-no-text mt-text-5">
        <div class="container custom-area">
            <div class="row">
                <div class="col-12 col-custom">
                    <div class="brand-logo-carousel swiper-container intro11-carousel-wrap arrow-style-3">
                        <div class="swiper-wrapper">
                            <div class="single-brand swiper-slide">
                                <a href="#">
                                    <img src="assets/images/brand/11.png" alt="Brand Logo">
                                </a>
                            </div>
                            <div class="single-brand swiper-slide">
                                <a href="#">
                                    <img src="assets/images/brand/12.png" alt="Brand Logo">
                                </a>
                            </div>
                            <div class="single-brand swiper-slide">
                                <a href="#">
                                    <img src="assets/images/brand/13.png" alt="Brand Logo">
                                </a>
                            </div>
                            <div class="single-brand swiper-slide">
                                <a href="#">
                                    <img src="assets/images/brand/14.png" alt="Brand Logo">
                                </a>
                            </div>
                            <div class="single-brand swiper-slide">
                                <a href="#">
                                    <img src="assets/images/brand/15.png" alt="Brand Logo">
                                </a>
                            </div>
                        </div>
                        <!-- Slider Navigation -->
                        <div class="home1-slider-prev swiper-button-prev main-slider-nav"><i class="lnr lnr-arrow-left"></i></div>
                        <div class="home1-slider-next swiper-button-next main-slider-nav"><i class="lnr lnr-arrow-right"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Brand Logo Area End Here -->
  <?php include 'footer.php'; ?>

    <!-- Scroll to Top Start -->
    <a class="scroll-to-top" href="#">
        <i class="lnr lnr-arrow-up"></i>
    </a>
    <!-- Scroll to Top End -->

    <!-- JS
============================================ -->


    <!-- jQuery JS -->
    <script src="assets/js/vendor/jquery-3.6.0.min.js"></script>
    <!-- jQuery Migrate JS -->
    <script src="assets/js/vendor/jquery-migrate-3.3.2.min.js"></script>
    <!-- Modernizer JS -->
    <script src="assets/js/vendor/modernizr-3.7.1.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="assets/js/vendor/bootstrap.bundle.min.js"></script>


    <!-- Swiper Slider JS -->
    <script src="assets/js/plugins/swiper-bundle.min.js"></script>
    <!-- nice select JS -->
    <script src="assets/js/plugins/nice-select.min.js"></script>
    <!-- Ajaxchimpt js -->
    <script src="assets/js/plugins/jquery.ajaxchimp.min.js"></script>
    <!-- Jquery Ui js -->
    <script src="assets/js/plugins/jquery-ui.min.js"></script>
    <!-- Jquery Countdown js -->
    <script src="assets/js/plugins/jquery.countdown.min.js"></script>
    <!-- jquery magnific popup js -->
    <script src="assets/js/plugins/jquery.magnific-popup.min.js"></script>

    <!-- Main JS -->
    <script src="assets/js/main.js"></script>


</body>

</html>
<style>
    /* ==========================
   RTL Arabic Home Page
========================== */

html[dir="rtl"] .intro11-slider-wrap,
html[dir="rtl"] .banner-area,
html[dir="rtl"] .product-area,
html[dir="rtl"] .product-countdown-area,
html[dir="rtl"] .brand-logo-area{
    direction: rtl;
}

/* ==========================
   Hero Slider
========================== */

html[dir="rtl"] .intro11-section{
    direction: rtl;
}

html[dir="rtl"] .intro11-content{
    text-align: right !important;
    margin-right: 8%;
    margin-left: auto;
}

html[dir="rtl"] .intro11-content .title,
html[dir="rtl"] .intro11-content .title-slider,
html[dir="rtl"] .intro11-content .desc-content{
    text-align: right !important;
}

html[dir="rtl"] .intro11-content .btn{
    float: right;
}

/* نقل الصورة لليسار والنص لليمين */

html[dir="rtl"] .slide-3{
    background-position: left center !important;
}

html[dir="rtl"] .slide-4{
    background-position: left center !important;
}

/* ==========================
   Slider Arrows
========================== */

html[dir="rtl"] .home1-slider-prev{
    right: 20px !important;
    left: auto !important;
}

html[dir="rtl"] .home1-slider-next{
    left: 20px !important;
    right: auto !important;
}

/* عكس شكل الأسهم */

html[dir="rtl"] .home1-slider-prev i{
    transform: rotate(180deg);
}

html[dir="rtl"] .home1-slider-next i{
    transform: rotate(180deg);
}

/* ==========================
   Categories
========================== */

html[dir="rtl"] .banner-title{
    text-align: center;
}

/* ==========================
   Product Sliders
========================== */

html[dir="rtl"] .product-slider,
html[dir="rtl"] .item-carousel-2,
html[dir="rtl"] .brand-logo-carousel{
    direction: rtl;
}

html[dir="rtl"] .product-content{
    text-align: right;
}

html[dir="rtl"] .product-title{
    text-align: right;
}

html[dir="rtl"] .price-box{
    text-align: right;
}

/* زر المفضلة */

html[dir="rtl"] .favourite-btn{
    left: 15px !important;
    right: auto !important;
}

/* Badge Offer */

html[dir="rtl"] .onsale{
    left: 15px !important;
    right: auto !important;
}

/* ==========================
   Product Navigation
========================== */

html[dir="rtl"] .carousel-nav-prev{
    right: -20px;
    left: auto;
}

html[dir="rtl"] .carousel-nav-next{
    left: -20px;
    right: auto;
}

/* عكس SVG */

html[dir="rtl"] .carousel-nav-prev svg,
html[dir="rtl"] .carousel-nav-next svg{
    transform: scaleX(-1);
}

/* ==========================
   Mobile
========================== */

@media (max-width:768px){

    html[dir="rtl"] .intro11-content{
        text-align:center !important;
        margin:0 auto;
        padding:0 20px;
    }

    html[dir="rtl"] .intro11-content .title,
    html[dir="rtl"] .intro11-content .title-slider,
    html[dir="rtl"] .intro11-content .desc-content{
        text-align:center !important;
    }

    html[dir="rtl"] .intro11-content .btn{
        float:none;
    }

    html[dir="rtl"] .slide-3,
    html[dir="rtl"] .slide-4{
        background-position:center center !important;
    }

    html[dir="rtl"] .carousel-nav-prev{
        right:5px;
    }

    html[dir="rtl"] .carousel-nav-next{
        left:5px;
    }
}
</style>