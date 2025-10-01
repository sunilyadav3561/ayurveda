<?php include 'include/header.php';
include 'include/navbar.php';
?>

<!--Top Banner-->
<section class="hero-about h-auto-r  change-line0bg">
    <div class="breadcrumb_wrapper__content pt-5 fadeIn fadeIn-top show">
        <h2 class="text-white ">Farmlife Ghee</h2>
        <nav aria-label="breadcrumb ">
            <ol class="breadcrumb justify-content-center" id="page-brd">
                <li class="breadcrumb-item "><a href="index.php" class="text-white">Home</a></li>
                <li class="breadcrumb-item active text-white-50" aria-current="page">Farmlife Ghee

                </li>
            </ol>
        </nav>
    </div>
</section>
<!--Buy Now-->
<section class="py-5">
    <div class="container py-5">
        <div class="row">
            <!-- Left Image + Thumbs -->
            <div class="col-lg-6">
                <div class="zoom-container" id="zoomContainer">
                    <img src="img/farmlife_ghee_400.jpg" class="zoom-image" id="mainImage" alt="Ayurvedic Product" />
                </div>

                <!-- <div class="thumbnail-list mt-3 thumbs">
                    <img src="images/product/Fragrance.avif" class="thumb active" onclick="changeImage(this)">
                    <img src="images/product/GIFTING-category.avif" class="thumb" onclick="changeImage(this)">
                    <img src="images/product/Hair-Care.avif" class="thumb" onclick="changeImage(this)">
                    <img src="images/product/Men.avif" class="thumb" onclick="changeImage(this)">
                </div> -->
            </div>

            <!-- Right Info -->
            <div class="col-lg-6">
                <div class="uppr-top-s">
                    <h4>FarmLife Ghee – Naturally Pure A2</h4>
                    <div class="mb-2">
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star-half-alt text-warning"></i>
                        <span class="text-muted">(87) Reviews</span>
                    </div>

                    <h5 class="text-danger">₹1,299.00 <del class="text-muted ms-2">₹1,499.00</del></h5>
                    <p class="text-muted">
                        Pure A2 ghee prepared using traditional Bilona method from Sahiwal cow’s milk.
                        Rich in natural aroma, nutrients and healthy fats for immunity, digestion & overall wellness.
                    </p>

                    <ul class="text-muted small mb-3 list-unstyled">
                        <li>✔ Made from Sahiwal cow’s A2 milk</li>
                        <li>✔ Prepared using traditional Bilona method</li>
                        <li>✔ Supports digestion & boosts immunity</li>
                        <li>✔ Naturally aromatic & rich in nutrients</li>
                    </ul>

                    <!-- Quantity with + and - -->
                    <div class="d-flex align-items-center mb-3">
                        <span class="me-2">Quantity:</span>
                        <div class="input-group" style="width: 120px;">
                            <button class="btn btn-outline-secondary" type="button" onclick="decreaseQty()">-</button>
                            <input type="text" id="quantityInput" class="form-control text-center" value="1">
                            <button class="btn btn-outline-secondary" type="button" onclick="increaseQty()">+</button>
                        </div>
                    </div>

                    <!-- Cart & Wishlist Buttons -->
                    <div class="d-flex gap-2 mb-3">
                        <a href="contact-us.php" class="btn btn-success">
                            <i class="fas fa-cart-plus me-1"></i> Add To Cart
                        </a>
                        <a href="contact-us.php" class="btn btn-warning">
                            <i class="fas fa-bolt me-1"></i> Inquiry Now
                        </a>
                    </div>

                    <!-- Meta Info -->
                    <p class="mb-1"><strong>Category:</strong> Natural Ghee</p>
                    <p class="mb-0"><strong>Availability:</strong> In Stock</p>
                </div>
            </div>

        </div>
    </div>
</section>



<section class="related-products py-5">
    <div class="container">
        <h3 class="mb-4 text-center">Related Products</h3>
        <div class="related-slider">
            <!-- Product Card 1 -->
            <div class="card p-2">
                <div class="img-wrapper">
                    <img src="img/l1.webp" class="card-img-top img-fluid" alt="FarmLife Ghee">
                    <div class="buy-overlay d-flex justify-content-center align-items-center">
                        <a href="contact-us.php" class="viewmore">View More </a>
                    </div>
                </div>
                <div class="card-body text-center">
                    <h5 class="card-title">FarmLife A2 Ghee</h5>
                    <p class="card-text">
                        <span class="text-muted text-decoration-line-through me-2">₹1,599</span>
                        <span class="fw-bold text-danger">₹1,299</span>
                    </p>
                    <div class="d-flex justify-content-center gap-3 mb-3">
                        <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-cart"></i></button>
                        <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-heart"></i></button>
                    </div>
                    <a href="contact-us.php" class="btn  w-100 text-uppercase by-btn">Buy Now</a>
                </div>
            </div>

            <!-- Product Card 2 -->
            <div class="card p-2">
                <div class="img-wrapper">
                    <img src="img/l2.webp" class="card-img-top img-fluid" alt="Desi Cow Ghee">
                    <div class="buy-overlay d-flex justify-content-center align-items-center">
                        <a href="contact-us.php" class="viewmore">View More </a>
                    </div>
                </div>
                <div class="card-body text-center">
                    <h5 class="card-title">Desi Cow Ghee</h5>
                    <p class="card-text">
                        <span class="text-muted text-decoration-line-through me-2">₹1,499</span>
                        <span class="fw-bold text-danger">₹1,199</span>
                    </p>
                    <div class="d-flex justify-content-center gap-3 mb-3">
                        <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-cart"></i></button>
                        <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-heart"></i></button>
                    </div>
                    <a href="contact-us.php" class="btn  w-100 text-uppercase by-btn">Buy Now</a>
                </div>
            </div>

            <!-- Product Card 3 -->
            <div class="card p-2">
                <div class="img-wrapper">
                    <img src="img/l3.webp" class="card-img-top img-fluid" alt="Organic Bilona Ghee">
                    <div class="buy-overlay d-flex justify-content-center align-items-center">
                        <a href="contact-us.php" class="viewmore">View More </a>
                    </div>
                </div>
                <div class="card-body text-center">
                    <h5 class="card-title">Organic Bilona Ghee</h5>
                    <p class="card-text">
                        <span class="text-muted text-decoration-line-through me-2">₹1,399</span>
                        <span class="fw-bold text-danger">₹1,099</span>
                    </p>
                    <div class="d-flex justify-content-center gap-3 mb-3">
                        <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-cart"></i></button>
                        <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-heart"></i></button>
                    </div>
                    <a href="contact-us.php" class="btn  w-100 text-uppercase by-btn">Buy Now</a>
                </div>
            </div>

            <!-- Product Card 4 -->
            <div class="card p-2">
                <div class="img-wrapper">
                    <img src="img/l4.jpg" class="card-img-top img-fluid" alt="Premium Gir Ghee">
                    <div class="buy-overlay d-flex justify-content-center align-items-center">
                        <a href="contact-us.php" class="viewmore">View More </a>
                    </div>
                </div>
                <div class="card-body text-center">
                    <h5 class="card-title">Premium Gir Ghee</h5>
                    <p class="card-text">
                        <span class="text-muted text-decoration-line-through me-2">₹1,799</span>
                        <span class="fw-bold text-danger">₹1,499</span>
                    </p>
                    <div class="d-flex justify-content-center gap-3 mb-3">
                        <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-cart"></i></button>
                        <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-heart"></i></button>
                    </div>
                    <a href="contact-us.php" class="btn  w-100 text-uppercase by-btn">Buy Now</a>
                </div>
            </div>

            <!-- Product Card 5 -->
            <div class="card p-2">
                <div class="img-wrapper">
                    <img src="img/l5.webp" class="card-img-top img-fluid" alt="Heritage A2 Ghee">
                    <div class="buy-overlay d-flex justify-content-center align-items-center">
                        <a href="contact-us.php" class="viewmore">View More </a>
                    </div>
                </div>
                <div class="card-body text-center">
                    <h5 class="card-title">Heritage A2 Ghee</h5>
                    <p class="card-text">
                        <span class="text-muted text-decoration-line-through me-2">₹1,699</span>
                        <span class="fw-bold text-danger">₹1,399</span>
                    </p>
                    <div class="d-flex justify-content-center gap-3 mb-3">
                        <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-cart"></i></button>
                        <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-heart"></i></button>
                    </div>
                    <a href="contact-us.php" class="btn  w-100 text-uppercase by-btn">Buy Now</a>
                </div>
            </div>
        </div>
    </div>
</section>





<section class="position-relative">
    <div class="color-wrapper">
        <!-- Rotating image trigger -->
        <div class="color-toggle" id="colorToggle">
            <img src="images/icon/color-wheel.png" alt="color">
        </div>

        <!-- Palette box -->
        <div class="color-palette" id="colorPalette">
            <h6>Primary Colors</h6>
            <div id="colors" style="display: flex; gap: 10px;">
                <div title="Reset to default"
                    style="background-color: rgb(204, 204, 204); width: 40px; height: 40px; border-radius: 6px; cursor: pointer; border: 2px solid transparent; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 18px; color: rgb(51, 51, 51);">
                    ↺</div>
                <div title="#FF5733"
                    style="background-color: rgb(255, 87, 51); width: 40px; height: 40px; border-radius: 6px; cursor: pointer; border: 2px solid transparent; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 18px; color: rgb(51, 51, 51);">
                </div>
                <div title="#28B463"
                    style="background-color: rgb(40, 180, 99); width: 40px; height: 40px; border-radius: 6px; cursor: pointer; border: 2px solid transparent; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 18px; color: rgb(51, 51, 51);">
                </div>
                <div title="#3498DB"
                    style="background-color: rgb(52, 152, 219); width: 40px; height: 40px; border-radius: 6px; cursor: pointer; border: 2px solid transparent; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 18px; color: rgb(51, 51, 51);">
                </div>
                <div title="#F1C40F"
                    style="background-color: rgb(241, 196, 15); width: 40px; height: 40px; border-radius: 6px; cursor: pointer; border: 2px solid transparent; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 18px; color: rgb(51, 51, 51);">
                </div>
                <div title="#9B59B6"
                    style="background-color: rgb(155, 89, 182); width: 40px; height: 40px; border-radius: 6px; cursor: pointer; border: 2px solid transparent; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 18px; color: rgb(51, 51, 51);">
                </div>
            </div>
        </div>
    </div>
</section>
<!--Footer-->

<?php include 'include/footer.php' ?>