<?php include 'header.php'; ?>
    <!-- Driver Points Status Banner (user_type_id = 5 only) -->
    <div id="driverPointsStatusBanner" style="display:none; margin: 0 0 10px;">
      <div class="container">
        <div id="driverPointsStatusBannerInner" style="border-radius: 8px; padding: 8px 12px; font-size: 13px; line-height: 1.35; font-weight: 600; border: 1px solid transparent;"></div>
      </div>
    </div>
    <!-- Slider/Intro Section Start - HIDDEN --> 
    <div class="intro11-slider-wrap section" id="home" style="display: none;">
      <div class="intro11-slider swiper-container">
        <div class="swiper-wrapper">
          <div
            class="intro11-section swiper-slide slide-1 slide-bg-1 bg-position"
          >
            <!-- Intro Content Start -->
            <div class="intro11-content text-start">
              <!-- <h3 class="title-slider text-uppercase">Top Trend</h3> -->
              <h2 class="title" data-translate="bring_moments"><?php echo t('bring_moments'); ?></h2>
              <p class="desc-content" data-translate="bring_moments_desc">
                <?php echo t('bring_moments_desc'); ?>
              </p>
              <a
                href="chat.php?category_id=6"
                class="btn flosun-button secondary-btn theme-color rounded-0"
                data-translate="chat_now"><?php echo t('chat_now'); ?></a
              >
            </div>
            <!-- Intro Content End -->
          </div>
          <div
            class="intro11-section swiper-slide slide-2 slide-bg-1 bg-position"
          >
            <!-- Intro Content Start -->
            <div class="intro11-content text-start">
              <!-- <h3 class="title-slider black-slider-title text-uppercase">
                Collection
              </h3> -->
              <h2 class="title" data-translate="find_venue">
               <?php echo t('find_venue'); ?>
              </h2>
              <p class="desc-content" data-translate="find_venue_desc">
                <?php echo t('find_venue_desc'); ?>
              </p>
              <a
                href="chat.php?category_id=3"
                class="btn flosun-button secondary-btn theme-color rounded-0"
                data-translate="chat_now"><?php echo t('chat_now'); ?></a
              >
            </div>
            <!-- Intro Content End -->
          </div>
          <div
            class="intro11-section swiper-slide slide-3 slide-bg-1 bg-position"
          >
            <!-- Intro Content Start -->
            <div class="intro11-content text-start">
              <!-- <h3 class="title-slider black-slider-title text-uppercase">
                Collection
              </h3> -->
              <h2 class="title" data-translate="baby_needs">
               <?php echo t('baby_needs'); ?>
              </h2>
              <p class="desc-content" data-translate="baby_needs_desc">
                <?php echo t('baby_needs_desc'); ?>
              </p>
              <a
                href="chat.php?category_id=5"
                class="btn flosun-button secondary-btn theme-color rounded-0"
                data-translate="chat_now"><?php echo t('chat_now'); ?></a
              >
            </div>
            <!-- Intro Content End -->
          </div>
          <div
            class="intro11-section swiper-slide slide-4 slide-bg-1 bg-position"
          >
            <!-- Intro Content Start -->
            <div class="intro11-content text-start">
              <!-- <h3 class="title-slider text-uppercase">Top Trend</h3> -->
              <h2 class="title" data-translate="personalize"><?php echo t('personalize'); ?></h2>
              <p class="desc-content" data-translate="personalize_desc">
                <?php echo t('personalize_desc'); ?>
              </p>
              <a
                href="chat.php?category_id=4"
                class="btn flosun-button secondary-btn theme-color rounded-0"
                data-translate="chat_now"><?php echo t('chat_now'); ?></a
              >
            </div>
            <!-- Intro Content End -->
          </div>
          <div
            class="intro11-section swiper-slide slide-5 slide-bg-1 bg-position"
          >
            <!-- Intro Content Start -->
            <div class="intro11-content text-start">
              <!-- <h3 class="title-slider black-slider-title text-uppercase">
                Collection
              </h3> -->
              <h2 class="title" data-translate="celebrate">
               <?php echo t('celebrate'); ?>
              </h2>
              <p class="desc-content" data-translate="celebrate_desc">
                <?php echo t('celebrate_desc'); ?>
              </p>
              <a
                href="chat.php?category_id=2"
                class="btn flosun-button secondary-btn theme-color rounded-0"
                data-translate="chat_now"><?php echo t('chat_now'); ?></a
              >
            </div>
            <!-- Intro Content End -->
          </div>
          <div
            class="intro11-section swiper-slide slide-6 slide-bg-1 bg-position"
          >
            <!-- Intro Content Start -->
            <div class="intro11-content text-start">
              <!-- <h3 class="title-slider black-slider-title text-uppercase">
                Collection
              </h3> -->
              <h2 class="title" data-translate="add_color">
               <?php echo t('add_color'); ?>
              </h2>
              <p class="desc-content" data-translate="add_color_desc">
                <?php echo t('add_color_desc'); ?>
              </p>
              <a
                href="chat.php?category_id=1"
                class="btn flosun-button secondary-btn theme-color rounded-0"
                data-translate="chat_now"><?php echo t('chat_now'); ?></a
              >
            </div>
            <!-- Intro Content End -->
          </div>
        </div>
        <!-- Slider Navigation -->
        <div class="home1-slider-prev swiper-button-prev main-slider-nav">
          <i class="lnr lnr-arrow-left"></i>
        </div>
        <div class="home1-slider-next swiper-button-next main-slider-nav">
          <i class="lnr lnr-arrow-right"></i>
        </div>
        <!-- Slider pagination -->
        <div class="swiper-pagination"></div>
      </div>
    </div>
    <!-- Slider/Intro Section End -->
    
    <!-- Points Banner Section -->
    <div id="pointsBannerSection" style="display: none; margin-bottom: 30px;">

    <style>
      /* Desktop only: adjust margin-top to -70px, keep margin-bottom 30px */
      @media (min-width: 992px) {
        #pointsBannerSection {
          margin-bottom: -70px !important;
        }
      }
    </style>
      <div class="container">
        <div class="row">
          <div class="col-12">
            <div id="pointsBannerContainer" style="position: relative; cursor: pointer; border-radius: 10px; overflow: hidden; margin-top: 120px; opacity: 1;">
              <img id="pointsBannerImage" src="" alt="Points Banner" style="width: 100%; height: 200px; display: block; transition: transform 0.3s ease; filter: none; -webkit-filter: none; image-rendering: -webkit-optimize-contrast; image-rendering: crisp-edges; opacity: 1; object-fit: cover;" />
              <!-- <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: rgba(0,0,0,1); border-radius: 50%; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; pointer-events: none;">
                <i class="fa fa-play" style="color: #fff; font-size: 24px; margin-left: 3px;"></i>
              </div> -->
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <!--Categories Area Start-->
    <div class="categories-area" id="products">
      <div class="container">
        <div class="row category-grid">
          <!-- Printing Category -->
          <div class="col-lg-2 col-md-4 col-sm-4 col-4 category-card-wrapper">
            <a href="shop-fullwidth.php?id=4" class="category-card category-card-printing">
              <div class="category-icon">
                <img src="assets/images/category/prints-w.gif" alt="<?php echo t('print'); ?>">
              </div>
              <div class="category-name" data-translate="print"><?php echo t('print'); ?></div>
            </a>
          </div>
          
          <!-- Balloons Category -->
          <div class="col-lg-2 col-md-4 col-sm-4 col-4 category-card-wrapper">
            <a href="shop-fullwidth.php?id=1" class="category-card category-card-balloons">
              <div class="category-icon">
                <img src="assets/images/category/balloon-w.gif" alt="<?php echo t('balloons'); ?>">
              </div>
              <div class="category-name" data-translate="balloons"><?php echo t('balloons'); ?></div>
            </a>
          </div>
          
          <!-- Flowers Category -->
          <div class="col-lg-2 col-md-4 col-sm-4 col-4 category-card-wrapper">
            <a href="shop-fullwidth.php?id=6" class="category-card category-card-flowers">
              <div class="category-icon">
                <img src="assets/images/category/flowers-w.gif" alt="<?php echo t('flowers'); ?>">
              </div>
              <div class="category-name" data-translate="flowers"><?php echo t('flowers'); ?></div>
            </a>
          </div>
          
          <!-- Events/Parties Category -->
          <div class="col-lg-2 col-md-4 col-sm-4 col-4 category-card-wrapper">
            <a href="shop-fullwidth.php?id=2" class="category-card category-card-parties">
              <div class="category-icon">
                <img src="assets/images/category/events-w.gif" alt="<?php echo t('events'); ?>">
              </div>
              <div class="category-name" data-translate="events"><?php echo t('events'); ?></div>
            </a>
          </div>
          
          <!-- Farms Category -->
          <div class="col-lg-2 col-md-4 col-sm-4 col-4 category-card-wrapper">
            <a href="shop-fullwidth.php?id=3" class="category-card category-card-farms">
              <div class="category-icon">
                <img src="assets/images/category/farms-w.gif" alt="<?php echo t('farms'); ?>">
              </div>
              <div class="category-name" data-translate="farms"><?php echo t('farms'); ?></div>
            </a>
          </div>
          
          <!-- Kids/Babies Category -->
          <div class="col-lg-2 col-md-4 col-sm-4 col-4 category-card-wrapper">
            <a href="shop-fullwidth.php?id=5" class="category-card category-card-kids">
              <div class="category-icon">
                <img src="assets/images/category/baby-w.gif" alt="<?php echo t('babys'); ?>">
              </div>
              <div class="category-name" data-translate="babys"><?php echo t('babys'); ?></div>
            </a>
          </div>
        </div>
      </div>
    </div>
    <!--Categories Area End-->
    
    <!-- Category Cards Styles -->
    <style>
    /* Categories Area Spacing */
    .categories-area {
        padding-top: 80px !important;
        /* padding-bottom: 60px !important; */
        margin-top: 0 !important;
    }
    
    /* Account for fixed header on desktop (≥1025px) */
    @media (min-width: 1025px) {
        .categories-area {
            padding-top: 100px !important;
        }
    }
    
    /* Category Grid - Mobile First */
    .category-grid {
        margin: 0 -10px;
        padding: 0 10px;
    }
    
    .category-card-wrapper {
        padding: 10px;
        margin-bottom: 20px;
    }
    
    .category-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        width: 100%;
        aspect-ratio: 1;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        text-decoration: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        padding: 20px;
        position: relative;
        overflow: hidden;
    }
    
    .category-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        text-decoration: none;
    }
    
    .category-card:active {
        transform: translateY(-2px);
    }
    
    /* Category Icon Container */
    .category-icon {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        max-width: 80%;
        margin-bottom: 10px;
    }
    
    .category-icon img {
        width: 100%;
        height: auto;
        max-width: 100%;
        object-fit: contain;
    }
    
    /* Category Name */
    .category-name {
        font-size: 16px;
        font-weight: 600;
        text-align: center;
        margin-top: auto;
        line-height: 1.2;
    }
    
    /* Category Background Colors - Matching Mobile App */
    .category-card-printing {
        background-color: #FFE5E5; /* Light pink */
    }
    
    .category-card-printing .category-name {
        color: #000;
    }
    
    .category-card-balloons {
        background-color: #E5F3FF; /* Light blue */
    }
    
    .category-card-balloons .category-name {
        color: #000;
    }
    
    .category-card-flowers {
        background-color: #E5FFE5; /* Light green */
    }
    
    .category-card-flowers .category-name {
        color: #000;
    }
    
    .category-card-parties {
        background-color: #000000; /* Black */
    }
    
    .category-card-parties .category-name {
        color: #FFFFFF; /* White text for contrast */
    }
    
    .category-card-farms {
        background-color: #F0E5FF; /* Light purple */
    }
    
    .category-card-farms .category-name {
        color: #000;
    }
    
    .category-card-kids {
        background-color: #FFE8D6; /* Light beige/orange */
    }
    
    .category-card-kids .category-name {
        color: #000;
    }
    
    /* Mobile (≤ 480px) */
    @media (max-width: 480px) {
        .categories-area {
            padding-top: 30px !important;
            padding-bottom: 40px !important;
        }
        
        .category-grid {
            margin: 0 -5px;
            padding: 0 5px;
        }
        
        .category-card-wrapper {
            padding: 5px;
            margin-bottom: 10px;
        }
        
        .category-card {
            padding: 12px;
            border-radius: 10px;
        }
        
        .category-icon {
            max-width: 65%;
        }
        
        .category-icon img {
            max-height: 50px;
        }
        
        .category-name {
            font-size: 12px;
            font-weight: 600;
        }
    }
    
    /* Tablet / iPad (481px – 1024px) */
    @media (min-width: 481px) and (max-width: 1024px) {
        .categories-area {
            padding-top: 90px !important;
            padding-bottom: 50px !important;
        }
        
        .category-grid {
            margin: 0 -12px;
            padding: 0 12px;
        }
        
        .category-card-wrapper {
            padding: 12px;
            margin-bottom: 24px;
        }
        
        .category-card {
            padding: 20px;
            border-radius: 12px;
        }
        
        .category-icon {
            max-width: 75%;
        }
        
        .category-icon img {
            max-height: 80px;
        }
        
        .category-name {
            font-size: 15px;
        }
    }
    
    /* Desktop (≥ 1025px) */
    @media (min-width: 1025px) {
        .category-grid {
            margin: 0 -15px;
            padding: 0 15px;
        }
        
        .category-card-wrapper {
            padding: 15px;
            margin-bottom: 30px;
        }
        
        .category-card {
            padding: 30px;
            border-radius: 16px;
        }
        
        .category-icon {
            max-width: 80%;
        }
        
        .category-icon img {
            max-height: 150px;
        }
        
        .category-name {
            font-size: 18px;
        }
    }
    
    /* RTL Support */
    html[dir="rtl"] .category-card {
        text-align: center;
    }
    
    html[dir="rtl"] .category-name {
        text-align: center;
    }
    
    /* Ensure proper spacing on all screen sizes */
    /* Points Banner - Mobile Responsive */
    @media (max-width: 768px) {
        #pointsBannerContainer {
            margin-top: 30px !important;
        }
    }
    
    @media (max-width: 575px) {
        .category-card-wrapper {
            margin-bottom: 12px;
        }
    }
    </style>
    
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
                                    <img src="<?php echo  IMG. $product['main_image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image-1 w-100" onerror="this.src='assets/images/product/small-size/1.jpg'; this.onerror=null;"/>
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
    <!-- Product Countdown Area Start Here -->
    <div class="product-countdown-area mt-text-3" id="weekly_offer">
      <div class="container custom-area">
        <div class="row">
          <!--Section Title Start-->
          <div class="col-12 col-custom">
            <div class="section-title text-center mb-30">
              <h3 class="section-title-3" data-translate="weekly_offer"><?php echo t('weekly_offer'); ?></h3>
            </div>
          </div>
          <!--Section Title End-->
        </div>
        <div class="row">
          <!--Countdown Start-->
          <div class="col-12 col-custom d-none">
            <div class="countdown-area">
              <div
                class="countdown-wrapper d-flex justify-content-center"
                data-countdown="2022/12/24"
              ></div>
            </div>
          </div>
          <!--Countdown End-->
        </div>
        <div class="row product-row">
          <div class="col-12 col-custom">
            <div
              class="item-carousel-2 swiper-container anime-element-multi product-area"
            >
              <div class="swiper-wrapper">
               
                <?php
                
                // Fetch weekly offer products
                $sql = "SELECT p.*, c.name as category_name, 
                        (SELECT id FROM categories WHERE id = c.parent_id) as main_category_id, 
                        (SELECT name FROM categories WHERE id = c.parent_id) as main_category_name
                        FROM products p
                        LEFT JOIN categories c ON p.category_id=c.id 
                        WHERE p.is_weekly_offer=1";

                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($product = $result->fetch_assoc()) {
                        ?>
                        <div class="single-item swiper-slide">
                            <!--Single Product Start-->
                            <div class="single-product position-relative mb-30">
                                <div class="product-image">
                                    <a class="d-block" href="product-details.php?id=<?php echo $product['id']; ?>">
                                        <img src="<?php echo  IMG. $product['main_image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image-1 w-100" onerror="this.src='assets/images/product/small-size/1.jpg'; this.onerror=null;"/>
                                        <!-- <img src="<?php echo  IMG. $product['image2']; ?>" alt="" class="product-image-2 position-absolute w-100" /> -->
                                    </a>
                                    <button type="button" class="favourite-btn position-absolute" data-product-id="<?php echo $product['id']; ?>" title="<?php echo t('add_to_favourites'); ?>" style="top: 15px; right: 15px; background: rgba(255,255,255,0.95); border: 1px solid rgba(0,0,0,0.1); border-radius: 50%; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; cursor: pointer; z-index: 10; transition: all 0.3s; box-shadow: 0 2px 8px rgba(0,0,0,0.15); padding: 0;">
                                        <i class="fa fa-heart-o" style="font-size: 16px; color: #666; line-height: 1;"></i>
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
                            <!--Single Product End-->
                        </div>
                        <?php
                    }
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
    <!-- Product Countdown Area End Here -->

<?php include 'footer.php'; ?>

<style>
/* Prevent horizontal scroll ONLY on mobile view - desktop remains unchanged */
@media (max-width: 767px) {
    html, body {
        overflow-x: hidden !important;
        max-width: 100vw !important;
    }
    
    body {
        position: relative;
        width: 100%;
    }
    
    /* Hide carousel navigation buttons on mobile */
    #best_seller .col-12.col-custom .carousel-nav-prev,
    #best_seller .col-12.col-custom .carousel-nav-next,
    #weekly_offer .col-12.col-custom .carousel-nav-prev,
    #weekly_offer .col-12.col-custom .carousel-nav-next {
        display: none !important;
    }
    
    /* Ensure product-countdown-area doesn't extend beyond viewport on mobile */
    .product-countdown-area {
        margin-left: 0 !important;
        margin-right: 0 !important;
    }
    
    /* Ensure swiper containers work properly on mobile */
    .product-slider.swiper-container,
    .item-carousel-2.swiper-container {
        overflow: hidden !important;
        width: 100% !important;
        max-width: 100% !important;
    }
    
    /* Prevent horizontal scroll but allow carousel to work */
    /* Don't apply overflow-x: hidden to rows - it breaks carousel */
    .container,
    .container-fluid {
        max-width: 100% !important;
    }
    
    /* Ensure carousel rows can work properly */
    #best_seller .product-row,
    #weekly_offer .product-row,
    #best_seller .product-row .col-12.col-custom,
    #weekly_offer .product-row .col-12.col-custom {
        overflow: visible !important;
    }
    
    /* Fix mobile menu horizontal scroll */
    .off-canvas-wrapper .off-canvas-inner-content {
        max-width: 100vw !important;
        overflow-x: hidden !important;
    }
    
    .off-canvas-wrapper .off-canvas-inner,
    .mobile-navigation {
        /* overflow-x: hidden !important; */
        max-width: 100% !important;
    }
}

/* Favourite Button Styles */
.favourite-btn {
    opacity: 0;
    transition: opacity 0.3s, transform 0.3s, box-shadow 0.3s;
    outline: none !important;
    top: 15px;
    right: 15px;
    background: rgba(255,255,255,0.95);
    border: 1px solid rgba(0,0,0,0.1);
    border-radius: 50%;
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 10;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    padding: 0;
}

/* RTL Support for Favourite Button */
html[dir="rtl"] .favourite-btn {
    right: auto;
    left: 15px;
}

.single-product:hover .favourite-btn {
    opacity: 1;
}
.favourite-btn.active {
    opacity: 1 !important; /* Always visible when active */
}
.favourite-btn:hover {
    transform: scale(1.1);
    background: rgba(255,255,255,1) !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2) !important;
}
.favourite-btn.active i.fa-heart-o:before {
    content: "\f004";
}
.favourite-btn.active i {
    color: #dc3545 !important;
}
.favourite-btn.loading {
    pointer-events: none;
    opacity: 0.6;
}
.favourite-btn i {
    display: inline-block;
    vertical-align: middle;
    font-size: 16px;
    color: #666;
    line-height: 1;
}

/* Price Box Styles */
.price-box {
    transition: color 0.3s ease;
    opacity: 1 !important;
    visibility: visible !important;
}
.price-box .regular-price {
    color: inherit;
    opacity: 1 !important;
    visibility: visible !important;
}
.price-box:hover .regular-price {
    color: #000000 !important;
    opacity: 1 !important;
    visibility: visible !important;
}
.single-product:hover .price-box {
    opacity: 1 !important;
    visibility: visible !important;
}
.single-product:hover .price-box .regular-price {
    color: #000000 !important;
    opacity: 1 !important;
    visibility: visible !important;
}

/* Standardize all product images to 300x300px for professional appearance */
.product-area .product-image-1,
.product-item .product-image-1 {
    width: 300px !important;
    height: 300px !important;
    object-fit: cover;
}

/* RTL Support for Intro Content */
html[dir="rtl"] .intro11-content.text-start {
    text-align: right !important;
}

html[dir="ltr"] .intro11-content.text-start {
    text-align: left !important;
}

/* RTL Support for Categories */
html[dir="rtl"] .categories-content {
    text-align: right;
    direction: rtl;
    font-family: 'Cairo', 'Noto Sans Arabic', 'Segoe UI', 'Segoe UI Arabic', 'Tahoma', 'Arial', sans-serif !important;
}

html[dir="ltr"] .categories-content {
    text-align: left;
    direction: ltr;
}

html[dir="rtl"] .categories-content h3,
html[dir="rtl"] .categories-content h4 {
    font-family: 'Cairo', 'Noto Sans Arabic', 'Segoe UI', 'Segoe UI Arabic', 'Tahoma', 'Arial', sans-serif !important;
    font-weight: 600;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

/* RTL Support for Product Content */
html[dir="rtl"] .product-content {
    text-align: right;
    direction: rtl;
    font-family: 'Cairo', 'Noto Sans Arabic', 'Segoe UI', 'Segoe UI Arabic', 'Tahoma', 'Arial', sans-serif !important;
}

html[dir="ltr"] .product-content {
    text-align: left;
    direction: ltr;
}

html[dir="rtl"] .product-content h4,
html[dir="rtl"] .product-content .title-2 {
    font-family: 'Cairo', 'Noto Sans Arabic', 'Segoe UI', 'Segoe UI Arabic', 'Tahoma', 'Arial', sans-serif !important;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

/* RTL Support for Slider Navigation */
html[dir="rtl"] .home1-slider-prev {
    right: auto;
    left: 20px;
}

html[dir="rtl"] .home1-slider-next {
    left: auto;
    right: 20px;
}

html[dir="rtl"] .swiper-button-prev {
    right: auto;
    left: 10px;
}

html[dir="rtl"] .swiper-button-next {
    left: auto;
    right: 10px;
}

/* RTL Support for Section Titles */
html[dir="rtl"] .section-title {
    direction: rtl;
    font-family: 'Cairo', 'Noto Sans Arabic', 'Segoe UI', 'Segoe UI Arabic', 'Tahoma', 'Arial', sans-serif !important;
}

html[dir="rtl"] .section-title-1,
html[dir="rtl"] .section-title-3 {
    direction: rtl;
    text-align: center;
    font-family: 'Cairo', 'Noto Sans Arabic', 'Segoe UI', 'Segoe UI Arabic', 'Tahoma', 'Arial', sans-serif !important;
    -webkit-font-smoothing: antialiased !important;
    -moz-osx-font-smoothing: grayscale !important;
    text-rendering: optimizeLegibility !important;
    font-feature-settings: "kern" 1 !important;
    unicode-bidi: embed;
}

/* Force font for section titles in both languages */
.section-title-1,
.section-title-3 {
    font-family: 'Cairo', 'Noto Sans Arabic', 'Segoe UI', 'Segoe UI Arabic', 'Tahoma', 'Arial', sans-serif !important;
}

html[dir="rtl"] .section-title span,
html[dir="rtl"] .section-title h3,
.section-title span,
.section-title h3 {
    font-family: 'Cairo', 'Noto Sans Arabic', 'Segoe UI', 'Segoe UI Arabic', 'Tahoma', 'Arial', sans-serif !important;
    -webkit-font-smoothing: antialiased !important;
    -moz-osx-font-smoothing: grayscale !important;
    text-rendering: optimizeLegibility !important;
}

/* Override any inline styles or other CSS that might be breaking fonts */
.section-title .section-title-1,
.section-title .section-title-3,
.section-title span.section-title-1,
.section-title h3.section-title-3 {
    font-family: 'Cairo', 'Noto Sans Arabic', 'Segoe UI', 'Segoe UI Arabic', 'Tahoma', 'Arial', sans-serif !important;
    -webkit-font-smoothing: antialiased !important;
    -moz-osx-font-smoothing: grayscale !important;
}

/* Ensure proper text alignment for all content */
html[dir="rtl"] .title,
html[dir="rtl"] .desc-content {
    text-align: right;
    direction: rtl;
    font-family: 'Cairo', 'Noto Sans Arabic', 'Segoe UI', 'Segoe UI Arabic', 'Tahoma', 'Arial', sans-serif !important;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

html[dir="ltr"] .title,
html[dir="ltr"] .desc-content {
    text-align: left;
    direction: ltr;
}

/* Fix font rendering for section titles - Strong override */
html[dir="rtl"] .section-title-1,
html[dir="rtl"] .section-title-3,
.section-title-1,
.section-title-3 {
    font-family: 'Cairo', 'Noto Sans Arabic', 'Segoe UI', 'Segoe UI Arabic', 'Tahoma', 'Arial', sans-serif !important;
    -webkit-font-smoothing: antialiased !important;
    -moz-osx-font-smoothing: grayscale !important;
    text-rendering: optimizeLegibility !important;
    font-feature-settings: "kern" 1 !important;
    unicode-bidi: embed !important;
    font-variant-ligatures: normal !important;
}

/* Banner Image Positioning - RTL Support */
/* English (LTR): Image on right */
html[dir="ltr"] .intro11-section.bg-position {
    background-position: right center !important;
}

/* Arabic (RTL): Image on left */
html[dir="rtl"] .intro11-section.bg-position {
    background-position: left center !important;
}

/* Alternative: If using background-position classes */
html[dir="ltr"] .intro11-section[class*="bg-position"] {
    background-position: right center !important;
}

html[dir="rtl"] .intro11-section[class*="bg-position"] {
    background-position: left center !important;
}

/* ============================================
   Professional Carousel Navigation Styles
   ============================================ */

/* Carousel Containers - Original Style Restored */
/* Only arrow positioning added, no other style changes */

/* Hide all pagination dots completely */
.product-slider .swiper-pagination,
.item-carousel-2 .swiper-pagination,
.swiper-pagination,
.default-pagination {
    display: none !important;
    visibility: hidden !important;
    opacity: 0 !important;
    height: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
}

/* Smooth Carousel Transitions - News Bar Style Continuous Scroll */
.product-slider.swiper-container,
.item-carousel-2.swiper-container {
    overflow: hidden;
    -webkit-backface-visibility: hidden;
    backface-visibility: hidden;
    -webkit-perspective: 1000px;
    perspective: 1000px;
}

.product-slider .swiper-wrapper,
.item-carousel-2 .swiper-wrapper {
    -webkit-transition-timing-function: linear !important;
    transition-timing-function: linear !important;
    will-change: transform;
    display: flex;
    align-items: stretch;
}

.product-slider .swiper-slide,
.item-carousel-2 .swiper-slide {
    -webkit-backface-visibility: hidden;
    backface-visibility: hidden;
    -webkit-transform: translateZ(0);
    transform: translateZ(0);
    will-change: transform;
    opacity: 1 !important;
    flex-shrink: 0;
    height: auto;
}

/* Prevent Product Image Flashing During Transitions */
.product-slider .swiper-slide .product-image,
.item-carousel-2 .swiper-slide .product-image {
    -webkit-backface-visibility: hidden;
    backface-visibility: hidden;
    -webkit-transform: translateZ(0);
    transform: translateZ(0);
    will-change: auto;
    opacity: 1 !important;
}

.product-slider .swiper-slide img,
.item-carousel-2 .swiper-slide img {
    -webkit-backface-visibility: hidden;
    backface-visibility: hidden;
    -webkit-transform: translateZ(0);
    transform: translateZ(0);
    image-rendering: -webkit-optimize-contrast;
    image-rendering: crisp-edges;
    opacity: 1 !important;
    transition: opacity 0.3s ease;
}

.product-slider .swiper-slide .single-product,
.item-carousel-2 .swiper-slide .single-product {
    -webkit-backface-visibility: hidden;
    backface-visibility: hidden;
    -webkit-transform: translateZ(0);
    transform: translateZ(0);
    opacity: 1 !important;
}

/* Ensure All Product Images Are Square - Mobile and Desktop */
#best_seller .product-image,
#weekly_offer .product-image {
    position: relative;
    width: 100%;
    padding-bottom: 100%; /* Creates square aspect ratio */
    overflow: hidden;
    display: block;
}

#best_seller .product-image a,
#weekly_offer .product-image a {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: block;
}

#best_seller .product-image img,
#weekly_offer .product-image img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
}

/* Ensure favorite button is positioned correctly on square images */
#best_seller .product-image .favourite-btn,
#weekly_offer .product-image .favourite-btn {
    position: absolute;
    z-index: 10;
}

/* Hide Navigation Buttons - Smooth Continuous Scroll Like News Bar */
#best_seller .carousel-nav-btn,
#weekly_offer .carousel-nav-btn {
    display: none !important;
    visibility: hidden !important;
    opacity: 0 !important;
}

/* Professional Navigation Buttons - Positioned Outside Cards (Hidden for news bar style) */
.carousel-nav-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 50px;
    height: 50px;
    background: #ffffff;
    border: 1px solid rgba(0, 0, 0, 0.1);
    border-radius: 50%;
    display: none !important;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 10 !important;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    color: #333;
    padding: 0;
    margin: 0;
    outline: none;
    -webkit-tap-highlight-color: transparent;
    visibility: hidden !important;
    opacity: 0 !important;
}

.carousel-nav-btn:hover {
    background: #ffffff;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    transform: translateY(-50%) scale(1.1);
    border-color: rgba(125, 160, 76, 0.3);
    background: #f8f9fa;
}

.carousel-nav-btn:active {
    transform: translateY(-50%) scale(0.95);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.carousel-nav-btn:focus {
    outline: 2px solid rgba(125, 160, 76, 0.3);
    outline-offset: 2px;
}

/* SVG Icon Styling */
.carousel-nav-btn svg {
    width: 24px;
    height: 24px;
    stroke: #333;
    transition: stroke 0.3s ease;
}

.carousel-nav-btn:hover svg {
    stroke: #7da04c;
}

/* Button Positioning - Outside the Cards */
/* Only positioning added, no container style changes */
.product-slider.swiper-container,
.item-carousel-2.swiper-container {
    position: relative;
}

/* Position arrows relative to the row container, not the swiper */
#best_seller .product-row,
#weekly_offer .product-row {
    position: relative;
    overflow: visible !important;
}

#best_seller .product-row .col-12.col-custom,
#weekly_offer .product-row .col-12.col-custom {
    position: relative;
    overflow: visible !important;
}


/* Arrows positioned relative to col-12, not swiper container */
/* Best Sellers arrows */
#best_seller .container.custom-area-2 {
    position: relative !important;
    overflow: visible !important;
}

#best_seller .col-12.col-custom {
    position: relative !important;
    overflow: visible !important;
}

/* Keep carousel containers with visible overflow on mobile for proper functionality */
/* Horizontal scroll is prevented at html/body level */

#best_seller .col-12.col-custom .carousel-nav-prev {
    left: -70px !important; /* Position outside the container */
}

#best_seller .col-12.col-custom .carousel-nav-next {
    right: -70px !important; /* Position outside the container */
}

/* Weekly Offers arrows */
#weekly_offer .col-12.col-custom {
    position: relative;
    overflow: visible !important;
}

#weekly_offer .col-12.col-custom .carousel-nav-prev {
    left: -70px; /* Position outside the container */
}

#weekly_offer .col-12.col-custom .carousel-nav-next {
    right: -70px; /* Position outside the container */
}

/* RTL Support */
html[dir="rtl"] #best_seller .col-12.col-custom .carousel-nav-prev,
html[dir="rtl"] #weekly_offer .col-12.col-custom .carousel-nav-prev {
    left: auto;
    right: -70px;
}

html[dir="rtl"] #best_seller .col-12.col-custom .carousel-nav-next,
html[dir="rtl"] #weekly_offer .col-12.col-custom .carousel-nav-next {
    right: auto;
    left: -70px;
}

html[dir="rtl"] #best_seller .col-12.col-custom .carousel-nav-prev svg,
html[dir="rtl"] #weekly_offer .col-12.col-custom .carousel-nav-prev svg {
    transform: scaleX(-1);
}

html[dir="rtl"] #best_seller .col-12.col-custom .carousel-nav-next svg,
html[dir="rtl"] #weekly_offer .col-12.col-custom .carousel-nav-next svg {
    transform: scaleX(-1);
}

/* Responsive Design */
/* Responsive Design */
@media (max-width: 991px) {
    #best_seller .col-12.col-custom .carousel-nav-prev,
    #weekly_offer .col-12.col-custom .carousel-nav-prev {
        left: -60px;
    }
    
    #best_seller .col-12.col-custom .carousel-nav-next,
    #weekly_offer .col-12.col-custom .carousel-nav-next {
        right: -60px;
    }
    
    html[dir="rtl"] #best_seller .col-12.col-custom .carousel-nav-prev,
    html[dir="rtl"] #weekly_offer .col-12.col-custom .carousel-nav-prev {
        right: -60px;
        left: auto;
    }
    
    html[dir="rtl"] #best_seller .col-12.col-custom .carousel-nav-next,
    html[dir="rtl"] #weekly_offer .col-12.col-custom .carousel-nav-next {
        left: -60px;
        right: auto;
    }
    
    .carousel-nav-btn {
        width: 44px;
        height: 44px;
    }
    
    .carousel-nav-btn svg {
        width: 22px;
        height: 22px;
    }
}

/* Hide Navigation Arrows on Mobile */
@media (max-width: 767px) {
    #best_seller .carousel-nav-btn,
    #weekly_offer .carousel-nav-btn {
        display: none !important;
        visibility: hidden !important;
        opacity: 0 !important;
    }
    
    #best_seller .col-12.col-custom .carousel-nav-prev,
    #weekly_offer .col-12.col-custom .carousel-nav-prev {
        left: -55px;
    }
    
    #best_seller .col-12.col-custom .carousel-nav-next,
    #weekly_offer .col-12.col-custom .carousel-nav-next {
        right: -55px;
    }
    
    html[dir="rtl"] #best_seller .col-12.col-custom .carousel-nav-prev,
    html[dir="rtl"] #weekly_offer .col-12.col-custom .carousel-nav-prev {
        right: -55px;
        left: auto;
    }
    
    html[dir="rtl"] #best_seller .col-12.col-custom .carousel-nav-next,
    html[dir="rtl"] #weekly_offer .col-12.col-custom .carousel-nav-next {
        left: -55px;
        right: auto;
    }
    
    .carousel-nav-btn {
        width: 42px;
        height: 42px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.1);
    }
    
    .carousel-nav-btn svg {
        width: 20px;
        height: 20px;
    }
    
    .carousel-nav-btn:hover {
        transform: translateY(-50%) scale(1.08);
    }
}

@media (max-width: 575px) {
    #best_seller .col-12.col-custom .carousel-nav-prev,
    #weekly_offer .col-12.col-custom .carousel-nav-prev {
        left: -50px;
    }
    
    #best_seller .col-12.col-custom .carousel-nav-next,
    #weekly_offer .col-12.col-custom .carousel-nav-next {
        right: -50px;
    }
    
    html[dir="rtl"] #best_seller .col-12.col-custom .carousel-nav-prev,
    html[dir="rtl"] #weekly_offer .col-12.col-custom .carousel-nav-prev {
        right: -50px;
        left: auto;
    }
    
    html[dir="rtl"] #best_seller .col-12.col-custom .carousel-nav-next,
    html[dir="rtl"] #weekly_offer .col-12.col-custom .carousel-nav-next {
        left: -50px;
        right: auto;
    }
    
    .carousel-nav-btn {
        width: 40px;
        height: 40px;
    }
    
    .carousel-nav-btn svg {
        width: 18px;
        height: 18px;
    }
}

/* Disable arrows when at start/end (optional - handled by Swiper) */
.carousel-nav-btn.swiper-button-disabled {
    opacity: 0.35;
    cursor: not-allowed;
    pointer-events: none;
}

/* Original carousel styles preserved - no modifications */

/* Ensure content positioning works with image flip */
html[dir="rtl"] .intro11-content {
    margin-right: auto;
    margin-left: 0;
}

html[dir="ltr"] .intro11-content {
    margin-left: auto;
    margin-right: 0;
}
</style>

<script>
(function($) {
    'use strict';
    
    // Get API base path from PHP (via config.php)
    const API_BASE = "<?php echo API_BASE; ?>";
    // console.log(API_BASE);
    
    // Check if user is logged in
    function isUserLoggedIn() {
        try {
            var userData = localStorage.getItem('user_data');
            return userData !== null;
        } catch (e) {
            return false;
        }
    }
    
    // Get user ID from localStorage
    function getUserId() {
        try {
            var userDataStr = localStorage.getItem('user_data');
            if (userDataStr) {
                var userData = JSON.parse(userDataStr);
                return userData.id || null;
            }
        } catch (e) {
            return null;
        }
        return null;
    }
    
    // Load favorite states from API
    function loadFavoriteStates(userId, callback) {
        var formData = new FormData();
        formData.append('client_id', userId);
        
        $.ajax({
            url: API_BASE + 'favourite_fetch_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success' && response.data) {
                    var favoriteProductIds = [];
                    response.data.forEach(function(favorite) {
                        if (favorite.product_id) {
                            favoriteProductIds.push(parseInt(favorite.product_id));
                        }
                    });
                    if (callback) callback(favoriteProductIds);
                } else {
                    if (callback) callback([]);
                }
            },
            error: function() {
                if (callback) callback([]);
            }
        });
    }
    
    // Initialize favorite buttons
    function initFavouriteButtons() {
        if (!isUserLoggedIn()) {
            // Hide all favorite buttons if user not logged in
            $('.favourite-btn').hide();
            return;
        }
        
        var userId = getUserId();
        if (!userId) {
            $('.favourite-btn').hide();
            return;
        }
        
        // Show favorite buttons
        $('.favourite-btn').show();
        
        // Load favorite states from API
        loadFavoriteStates(userId, function(favoriteProductIds) {
            // Mark buttons as active for favorited products
            $('.favourite-btn').each(function() {
                var $btn = $(this);
                var productId = parseInt($btn.data('product-id'));
                if (favoriteProductIds.indexOf(productId) !== -1) {
                    $btn.addClass('active');
                }
            });
        });
        
        // Handle favorite button clicks
        $('.favourite-btn').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            var $btn = $(this);
            var productId = $btn.data('product-id');
            var userId = getUserId();
            
            if (!userId) {
                alert('Please login to add favorites.');
                window.location.href = 'login.php';
                return;
            }
            
            if ($btn.hasClass('loading')) {
                return; // Already processing
            }
            
            // Toggle visual state immediately
            $btn.toggleClass('active');
            $btn.addClass('loading');
            
            // Prepare form data
            var formData = new FormData();
            formData.append('product_id', productId);
            formData.append('client_id', userId);
            
            // Call API
            $.ajax({
                url: API_BASE + 'favourite_insert_api.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    $btn.removeClass('loading');
                    
                    if (response.status === 'success') {
                        // Update icon based on message
                        if (response.message.includes('removed')) {
                            $btn.removeClass('active');
                        } else {
                            $btn.addClass('active');
                        }
                    }
                },
                error: function(xhr, status, error) {
                    $btn.removeClass('loading');
                    // Revert toggle on error
                    $btn.toggleClass('active');
                    
                    // Try to parse error response
                    var errorMsg = 'Failed to update favorite. Please try again.';
                    if (xhr.responseText) {
                        try {
                            var response = JSON.parse(xhr.responseText);
                            if (response.message) {
                                errorMsg = response.message;
                            }
                        } catch (e) {
                            // Not JSON
                        }
                    }
                    console.error('Favorite error:', errorMsg);
                }
            });
        });
    }
    
    // Initialize on page load
    $(document).ready(function() {
        initFavouriteButtons();
    });
    
})(jQuery);

// Points Banner System
(function() {
    'use strict';
    var apiBaseForDriverBanner = (typeof API_BASE !== 'undefined' && API_BASE) ? API_BASE : "<?php echo API_BASE; ?>";
    
    // Determine IMG base URL
    var IMG_BASE = "<?php echo IMG; ?>";
    
    // Load points banner for home page
    function loadPointsBanner() {
        $.ajax({
            url: API_BASE + 'points_banner_fetch_api.php',
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                console.log('Points Banner API Response:', response);
                if (response.status === 'success' && response.data && response.data.is_active == 1) {
                    var media = response.data;
                    if (media.image_url) {
                        var $section = $('#pointsBannerSection');
                        var $container = $('#pointsBannerContainer');
                        var $image = $('#pointsBannerImage');
                        
                        console.log('Loading banner image:', media.image_url);
                        // Ensure no blur effects and no opacity
                        $image.css({
                            'filter': 'none',
                            '-webkit-filter': 'none',
                            'image-rendering': '-webkit-optimize-contrast',
                            'image-rendering': 'crisp-edges',
                            'opacity': '1'
                        });
                        $container.css('opacity', '1');
                        $image.attr('src', media.image_url);
                        
                        // Handle image load
                        $image.on('load', function() {
                            console.log('Banner image loaded successfully');
                            // Ensure no blur after load and no opacity
                            $(this).css({
                                'filter': 'none',
                                '-webkit-filter': 'none',
                                'image-rendering': '-webkit-optimize-contrast',
                                'image-rendering': 'crisp-edges',
                                'opacity': '1'
                            });
                            $container.css('opacity', '1');
                            $section.fadeIn(500);
                        });
                        
                        // Handle image error
                        $image.on('error', function() {
                            console.error('Failed to load banner image:', media.image_url);
                            $section.hide();
                        });
                        
                        // Add click handler to open video modal
                        if (media.video_url) {
                            $container.off('click').on('click', function() {
                                openPointsBannerVideoModal(media.video_url);
                            });
                            
                            // Add hover effect
                            $container.css('transition', 'transform 0.3s ease');
                            $container.on('mouseenter', function() {
                                $(this).css('transform', 'scale(1.02)');
                            }).on('mouseleave', function() {
                                $(this).css('transform', 'scale(1)');
                            });
                        } else {
                            // Remove click handler if no video
                            $container.off('click');
                        }
                    } else {
                        console.log('No image URL in banner data');
                    }
                } else {
                    console.log('Banner not active or no data:', response);
                }
            },
            error: function(xhr, status, error) {
                console.error('Points banner API error:', status, error, xhr.responseText);
            }
        });
    }
    
    // Open video modal
    function openPointsBannerVideoModal(videoUrl) {
        var modalHtml = `
            <div class="modal fade" id="pointsBannerVideoModal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                    <div class="modal-content" style="background: #000;">
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="position: absolute; top: 10px; right: 15px; z-index: 1000; color: #fff; font-size: 30px; background: rgba(0,0,0,0.5); border: none; border-radius: 50%; width: 40px; height: 40px; line-height: 40px; text-align: center;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <div class="modal-body" style="padding: 0;">
                            <video controls autoplay style="width: 100%; height: auto; display: block;">
                                <source src="${videoUrl}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Remove existing modal if any
        $('#pointsBannerVideoModal').remove();
        
        // Add modal to body
        $('body').append(modalHtml);
        
        // Show modal
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            var modalElement = document.getElementById('pointsBannerVideoModal');
            var modal = new bootstrap.Modal(modalElement);
            modal.show();
            
            // Clean up on close
            modalElement.addEventListener('hidden.bs.modal', function() {
                $(this).remove();
            });
        } else {
            $('#pointsBannerVideoModal').modal('show');
            $('#pointsBannerVideoModal').on('hidden.bs.modal', function() {
                $(this).remove();
            });
        }
    }
    
    // Load management modal content
    function loadPointsBannerManagement() {
        var $content = $('#pointsBannerContent');
        $content.html('<div style="text-align: center; padding: 40px;"><i class="fa fa-spinner fa-spin" style="font-size: 32px; color: #7da04c;"></i><p style="margin-top: 15px; color: #666;">Loading...</p></div>');
        
        $.ajax({
            url: API_BASE + 'points_banner_fetch_api.php',
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success' && response.data) {
                    // Show edit form
                    renderEditForm(response.data);
                } else {
                    // Show add form
                    renderAddForm();
                }
            },
            error: function() {
                // Show add form on error (assume no media exists)
                renderAddForm();
            }
        });
    }
    
    // Render add form
    function renderAddForm() {
        var formHtml = `
            <form id="pointsBannerForm" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-12">
                        <h5 style="margin-bottom: 15px; font-weight: 600;">Banner Image</h5>
                        <div class="form-group">
                            <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                            <small class="form-text text-muted">Upload points banner image (for all languages)</small>
                        </div>
                    </div>
                </div>
                <div class="row" style="margin-top: 20px;">
                    <div class="col-md-12">
                        <h5 style="margin-bottom: 15px; font-weight: 600;">Banner Video</h5>
                        <div class="form-group">
                            <input type="file" class="form-control" id="video" name="video" accept="video/*" required>
                            <small class="form-text text-muted">Upload points banner video (for all languages)</small>
                        </div>
                    </div>
                </div>
                <div class="form-group" style="margin-top: 20px;">
                    <label>
                        <input type="checkbox" name="is_active" value="1" checked> Active (Show on home page)
                    </label>
                </div>
                <div style="margin-top: 30px; text-align: center;">
                    <button type="submit" class="btn flosun-button secondary-btn theme-color rounded-0" style="min-width: 150px;">
                        <i class="fa fa-save" style="margin-right: 8px;"></i>Create
                    </button>
                </div>
            </form>
        `;
        
        $('#pointsBannerContent').html(formHtml);
        
        // Handle form submission
        $('#pointsBannerForm').on('submit', function(e) {
            e.preventDefault();
            createPointsBanner();
        });
    }
    
    // Render edit form
    function renderEditForm(data) {
        var formHtml = `
            <form id="pointsBannerForm" enctype="multipart/form-data">
                <input type="hidden" name="id" value="${data.id}">
                <div class="row">
                    <div class="col-md-12">
                        <h5 style="margin-bottom: 15px; font-weight: 600;">Banner Image</h5>
                        ${data.image ? `<div style="margin-bottom: 10px;"><img src="${IMG_BASE}${data.image}" style="max-width: 100%; height: auto; border-radius: 5px; margin-bottom: 10px;" /></div>` : ''}
                        <div class="form-group">
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <small class="form-text text-muted">Leave empty to keep current image</small>
                        </div>
                    </div>
                </div>
                <div class="row" style="margin-top: 20px;">
                    <div class="col-md-12">
                        <h5 style="margin-bottom: 15px; font-weight: 600;">Banner Video</h5>
                        ${data.video ? `<div style="margin-bottom: 10px;"><video src="${IMG_BASE}${data.video}" controls style="max-width: 100%; height: auto; border-radius: 5px; margin-bottom: 10px;"></video></div>` : ''}
                        <div class="form-group">
                            <input type="file" class="form-control" id="video" name="video" accept="video/*">
                            <small class="form-text text-muted">Leave empty to keep current video</small>
                        </div>
                    </div>
                </div>
                <div class="form-group" style="margin-top: 20px;">
                    <label>
                        <input type="checkbox" name="is_active" value="1" ${data.is_active == 1 ? 'checked' : ''} id="toggleActive"> Active (Show on home page)
                    </label>
                </div>
                <div style="margin-top: 30px; text-align: center;">
                    <button type="submit" class="btn flosun-button secondary-btn theme-color rounded-0" style="min-width: 150px;">
                        <i class="fa fa-save" style="margin-right: 8px;"></i>Update
                    </button>
                </div>
            </form>
        `;
        
        $('#pointsBannerContent').html(formHtml);
        
        // Handle form submission
        $('#pointsBannerForm').on('submit', function(e) {
            e.preventDefault();
            updatePointsBanner();
        });
        
        // Handle toggle
        $('#toggleActive').on('change', function() {
            togglePointsBannerStatus(data.id, $(this).is(':checked') ? 1 : 0);
        });
    }
    
    // Create points banner
    function createPointsBanner() {
        var userDataStr = localStorage.getItem('user_data');
        if (!userDataStr) {
            alert('Please login to manage points banner.');
            return;
        }
        
        var userData = JSON.parse(userDataStr);
        if (userData.user_type_id != 1) {
            alert('Admin access only.');
            return;
        }
        
        var formData = new FormData($('#pointsBannerForm')[0]);
        formData.append('user_id', userData.id);
        formData.append('is_active', $('#pointsBannerForm input[name="is_active"]').is(':checked') ? 1 : 0);
        
        $.ajax({
            url: API_BASE + 'points_banner_create_api.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    alert('Points banner created successfully!');
                    loadPointsBannerManagement();
                    loadPointsBanner(); // Reload on home page
                } else {
                    alert('Error: ' + (response.message || 'Failed to create points banner.'));
                }
            },
            error: function(xhr) {
                var errorMsg = 'Failed to create points banner.';
                try {
                    var response = JSON.parse(xhr.responseText);
                    if (response.message) errorMsg = response.message;
                } catch(e) {}
                alert('Error: ' + errorMsg);
            }
        });
    }
    
    // Update points banner
    function updatePointsBanner() {
        var userDataStr = localStorage.getItem('user_data');
        if (!userDataStr) {
            alert('Please login to manage points banner.');
            return;
        }
        
        var userData = JSON.parse(userDataStr);
        if (userData.user_type_id != 1) {
            alert('Admin access only.');
            return;
        }
        
        var formData = new FormData($('#pointsBannerForm')[0]);
        formData.append('user_id', userData.id);
        
        $.ajax({
            url: API_BASE + 'points_banner_update_api.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    alert('Points banner updated successfully!');
                    loadPointsBannerManagement();
                    loadPointsBanner(); // Reload on home page
                } else {
                    alert('Error: ' + (response.message || 'Failed to update points banner.'));
                }
            },
            error: function(xhr) {
                var errorMsg = 'Failed to update points banner.';
                try {
                    var response = JSON.parse(xhr.responseText);
                    if (response.message) errorMsg = response.message;
                } catch(e) {}
                alert('Error: ' + errorMsg);
            }
        });
    }
    
    // Toggle points banner status
    function togglePointsBannerStatus(id, isActive) {
        var userDataStr = localStorage.getItem('user_data');
        if (!userDataStr) return;
        
        var userData = JSON.parse(userDataStr);
        if (userData.user_type_id != 1) return;
        
        $.ajax({
            url: API_BASE + 'points_banner_toggle_api.php',
            method: 'POST',
            data: {
                id: id,
                is_active: isActive,
                user_id: userData.id
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    loadPointsBanner(); // Reload on home page
                }
            },
            error: function() {
                // Revert checkbox on error
                $('#toggleActive').prop('checked', !isActive);
            }
        });
    }
    
    // Load management modal when opened
    $('#pointsBannerModal').on('show.bs.modal', function() {
        loadPointsBannerManagement();
    });
    
    // Initialize points banner on page load
    $(document).ready(function() {
        loadPointsBanner();
        loadDriverPointsStatusBanner();
    });

    // Driver-only slim textual banner that reflects current points settings mode/limits.
    function loadDriverPointsStatusBanner() {
        var userData = null;
        try { userData = JSON.parse(localStorage.getItem('user_data') || '{}'); } catch (e) { userData = null; }
        if (!userData || parseInt(userData.user_type_id, 10) !== 5) {
            $('#driverPointsStatusBanner').hide();
            return;
        }

        $.ajax({
            // Use driver balance API to avoid relying on job_id in localStorage.
            url: apiBaseForDriverBanner + 'driver_points_balance_fetch_api.php',
            method: 'POST',
            dataType: 'json',
            data: {
                user_id: parseInt(userData.id, 10) || 0
            },
            success: function(response) {
                var setting = response && response.status === 'success' && response.data ? response.data.active_setting : null;
                if (!setting) {
                    $('#driverPointsStatusBanner').hide();
                    return;
                }
                var isArabic = (document.documentElement.getAttribute('dir') === 'rtl');
                var effect = parseInt(setting.points_effect, 10) === 1;
                var pointsValue = parseInt(setting.points_value, 10) || 0;
                var redeemLimit = parseInt(setting.redeem_limit_points, 10) || 0;
                var paymentLimit = parseInt(setting.payment_limit_points, 10) || 0;

                var modeText = isArabic ? (effect ? 'زيادة' : 'نقصان') : (effect ? 'Increase' : 'Decrease');
                var msg = isArabic
                    ? ('وضع النقاط الحالي: ' + modeText + ' | القيمة: ' + pointsValue + ' | أعلى حد للتجميع: ' + redeemLimit + ' | أعلى حد الدفع: ' + paymentLimit)
                    : ('Current points mode: ' + modeText + ' | Value: ' + pointsValue + ' | Max collect: ' + redeemLimit + ' | Max payment: ' + paymentLimit);

                var $inner = $('#driverPointsStatusBannerInner');
                $inner.text(msg);
                if (effect) {
                    $inner.css({
                        background: '#e8f5e9',
                        color: '#1b5e20',
                        borderColor: '#a5d6a7'
                    });
                } else {
                    $inner.css({
                        background: '#fff3e0',
                        color: '#e65100',
                        borderColor: '#ffcc80'
                    });
                }
                $('#driverPointsStatusBanner').show();
            },
            error: function() {
                $('#driverPointsStatusBanner').hide();
            }
        });
    }
    
})();
</script>