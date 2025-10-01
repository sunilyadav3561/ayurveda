<?php include 'include/header.php' ?>
<?php include 'include/navbar.php' ?>

<!--Top Banner-->
<section class="hero-about h-auto-r  change-line0bg">
    <div class="breadcrumb_wrapper__content pt-5 fadeIn fadeIn-top show">
        <h2 class="text-white ">About Us</h2>
        <nav aria-label="breadcrumb ">
            <ol class="breadcrumb justify-content-center" id="page-brd">
                <li class="breadcrumb-item "><a href="index.php" class="text-white">Home</a></li>
                <li class="breadcrumb-item active text-white-50" aria-current="page">About Us

                </li>
            </ol>
        </nav>
    </div>
</section>
<!-- About Us Section -->
<section class="aboutus py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">

            <!-- Image Left -->
            <div class="col-md-6 mb-4 mb-md-0 animate__animated animate__fadeInLeft">
                <img src="img/bannera.png" alt="About Ayurveda" class="img-fluid rounded-4 shadow">
            </div>

            <!-- Content Right -->
            <div class="col-md-6 custom_color animate__animated animate__fadeInRight">
                <h2 class="mb-3 fw-bold " style="color: #360000;">About Us – FarmLife Ghee</h2>
                <p class="lead1">
                    At FarmLife Ghee, we are committed to delivering the highest quality A2 ghee that is naturally pure
                    and full of rich nutrition. Made from the milk of well-fed, grass-grazing cows, our ghee retains all
                    essential nutrients and traditional taste. Perfect for cooking, medicinal use, or enhancing your
                    daily health, FarmLife Ghee brings the goodness of farm freshness directly to your home. Our focus
                    is purity, health, and tradition, ensuring you get 100% natural and chemical-free ghee every time.
                </p>
            </div>

        </div>
    </div>
</section>

<section class="position-relative">
    <div class="color-wrapper">
        <!-- Rotating image trigger -->
        <div class="color-toggle" id="colorToggle">
            <img src="images/icon/color-wheel.png" alt="color" />
        </div>

        <!-- Palette box -->
        <div class="color-palette" id="colorPalette">
            <h6>Primary Colors</h6>
            <div id="colors" style="display: flex; gap: 10px;"></div>
        </div>
    </div>
</section>
<!--News Latter-->
<section class="newsletter-wrapper py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div
                    class="bg-white shadow rounded  d-flex flex-column flex-md-row align-items-center justify-content-between bg-warr-pe">
                    <div class="mb-3 mb-md-0">
                        <h5 class="mb-1">Newsletter</h5>
                        <p class="mb-0 text-muted small">Signup our newsletter to get update information, news,
                            insight or
                            promotions.</p>
                    </div>
                    <form class="d-flex w-100 w-md-auto">
                        <input type="email" class="form-control me-2" placeholder="Enter your email">
                        <a href="#" class="btn  w-100 text-uppercase by-btn" tabindex="0"> <i
                                class="fas fa-envelope me-1"></i>
                            Sign up</a>

                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'include/footer.php' ?>