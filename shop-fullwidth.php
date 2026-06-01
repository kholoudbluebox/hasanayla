<?php include 'header.php'; ?>
    <!-- Breadcrumb Area Start Here -->
    <div class="breadcrumbs-area position-relative">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="breadcrumb-content position-relative section-content">
                        <h3 class="title-3" data-translate="products_page"><?php echo t('products_page'); ?></h3>
                        <ul>
                            <li><a href="index.php" data-translate="home"><?php echo t('home'); ?></a></li>
                            <li data-translate="product"><?php echo t('product'); ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Area End Here -->
    <!-- Shop Main Area Start Here -->
    <div class="shop-main-area">
        <div class="container container-default custom-area">
            <div class="row flex-row-reverse">
                <div class="col-12 col-custom widget-mt">
                    <!--shop toolbar start-->
                    <?php
                    // Get parent id safely (avoid SQL injection by forcing it to integer)
                    $parent_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
                    
                    ?>
                    <!-- Shop Wrapper Start -->
                    <div class="row shop_wrapper grid_4">
                        
                        <?php
                        // Fetch all categories without pagination or sorting
                        $sql = "SELECT * FROM categories WHERE parent_id = $parent_id ORDER BY name ASC";
                        $result = mysqli_query($conn, $sql);

                        if (mysqli_num_rows($result) > 0) {
                            while ($category = mysqli_fetch_assoc($result)) {
                                ?>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-6 col-custom product-area">
                                    <div class="product-item">
                                        <div class="single-product position-relative mr-0 ml-0">
                                            <div class="product-image">
                                                <a class="d-block" href="category-details.php?id=<?php echo $category['id']; ?>">
                                                    <img src="<?php echo  IMG. $category['image']; ?>" alt="<?php echo htmlspecialchars($category['name']); ?>" class="product-image-1 w-100" onerror="this.src='assets/images/category/balloon.gif'; this.onerror=null;">
                                                    <!-- <img src="<?php echo  IMG. $category['image2']; ?>" alt="" class="product-image-2 position-absolute w-100"> -->
                                                </a>
                                                <!-- <div class="add-action d-flex flex-column position-absolute">
                                                    <a href="compare.php?cat=<?php echo $category['id']; ?>" title="Compare">
                                                        <i class="lnr lnr-sync" data-toggle="tooltip" data-placement="left" title="Compare"></i>
                                                    </a>
                                                    <a href="wishlist.php?cat=<?php echo $category['id']; ?>" title="Add To Wishlist">
                                                        <i class="lnr lnr-heart" data-toggle="tooltip" data-placement="left" title="Wishlist"></i>
                                                    </a>
                                                    <a href="#exampleModalCenter" title="Quick View" data-bs-toggle="modal" data-bs-target="#exampleModalCenter">
                                                        <i class="lnr lnr-eye" data-toggle="tooltip" data-placement="left" title="Quick View"></i>
                                                    </a>
                                                </div> -->
                                            </div>
                                            <div class="product-content">
                                                <div class="product-title">
                                                    <h4 class="title-2">
                                                        <a href="category-details.php?id=<?php echo $category['id']; ?>">
                                                            <?php echo htmlspecialchars($category['name']); ?>
                                                        </a>
                                                    </h4>
                                                </div>
                                                <!-- <div class="product-rating">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star-o"></i>
                                                    <i class="fa fa-star-o"></i>
                                                </div> -->
                                                <?php if (!empty($category['price'])) { ?>
                                                <div class="price-box">
                                                    <span class="regular-price">JD<?php echo number_format($category['price'], 2); ?></span>
                                                   
                                                </div>
                                                <?php } ?>
                                                <!-- <a href="cart.php?cat=<?php echo $category['id']; ?>" class="btn product-cart">Add to Cart</a> -->
                                            </div>
                                            <div class="product-content-listview">
                                                <div class="product-title">
                                                    <h4 class="title-2">
                                                        <a href="category-details.php?id=<?php echo $category['id']; ?>">
                                                            <?php echo htmlspecialchars($category['name']); ?>
                                                        </a>
                                                    </h4>
                                                </div>
                                               
                                                <?php if (!empty($category['price'])) { ?>
                                                <div class="price-box">
                                                    <span class="regular-price">JD<?php echo number_format($category['price'], 2); ?></span>
                                                   
                                                </div>
                                                <?php } ?>
                                                <?php //if (!empty($category['description'])) { ?>
                                                <!-- <p class="desc-content"><?php echo htmlspecialchars($category['description']); ?></p> -->
                                                <?php //} ?>
                                                <div class="button-listview">
                                                    <!-- <a href="cart.php?cat=<?php echo $category['id']; ?>" class="btn product-cart button-icon flosun-button dark-btn">
                                                        <span>Add to Cart</span>
                                                    </a> -->
                                                    <a class="list-icon" href="compare.php?cat=<?php echo $category['id']; ?>">
                                                        <i class="lnr lnr-sync"></i>
                                                    </a>
                                                    <a class="list-icon" href="wishlist.php?cat=<?php echo $category['id']; ?>">
                                                        <i class="lnr lnr-heart"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        } else {
                            echo "<p data-translate=\"no_categories\">" . t('no_categories') . "</p>";
                        }
                        ?>

                        
                    </div>
                    <!-- Shop Wrapper End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Shop Main Area End Here -->
     
<style>
/* Make Product Images Square - Same as Best Seller and Weekly Offer */
.shop-main-area .product-image {
    position: relative;
    width: 100%;
    padding-bottom: 100%; /* Creates square aspect ratio */
    overflow: hidden;
    display: block;
}

.shop-main-area .product-image a {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: block;
}

.shop-main-area .product-image img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
}
</style>
     
<?php include 'footer.php'; ?>