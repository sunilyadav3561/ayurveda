<?php include 'include/header.php' ?>
<?php include 'include/navbar.php' ?>

<!--Top Banner-->
<section class="hero-about h-auto-r  change-line0bg">
    <div class="breadcrumb_wrapper__content pt-5 fadeIn fadeIn-top show">
        <h2 class="text-white ">Contact us</h2>
        <nav aria-label="breadcrumb ">
            <ol class="breadcrumb justify-content-center" id="page-brd">
                <li class="breadcrumb-item "><a href="index.html" class="text-white">Home</a></li>
                <li class="breadcrumb-item active text-white-50" aria-current="page">Contact us

                </li>
            </ol>
        </nav>
    </div>
</section>

<!--Contact us-->
<section>
    <div class="container contact-section">
        <div class="row">
            <div class="col-md-6">
                <div class="contact-card">
                    <h3 class="mb-4 test-hh">Get in Touch</h3>
                    <form>
                        <!-- Full Name -->
                        <div class="mb-3">
                            <label class="form-label" for="contactName">Full Name</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" name="contact_name" id="contactName" class="form-control input-name"
                                    placeholder="Enter your name">
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label" for="contactEmail">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" name="contact_email" id="contactEmail"
                                    class="form-control input-email" placeholder="Enter your email">
                            </div>
                        </div>

                        <!-- Message -->
                        <div class="mb-3">
                            <label class="form-label" for="contactMessage">Message</label>
                            <textarea name="contact_message" id="contactMessage" class="form-control input-message"
                                rows="5" placeholder="Write your message..."></textarea>
                        </div>

                        <!-- Submit -->
                        <button type="submit" class="btn  w-100 by-btn">Send Message</button>
                    </form>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="get-card">
                        <h4 class="test-hh">FarmLife Ghee</h4>
                        <p>manufacturer of ayurvedic medicine wholesale retailer</p>
                        <p><i class="fa-solid fa-phone" style="color: #629d23;"></i> 91+9868259025, 91+8595259025
                        </p>
                        <p>Lic No . 12722050000332 <br>GSTIN - 09BDHPD0319Q2ZC</p>
                    </div>
                </div>

                <h3 class="mb-3 test-hh mt-4">Our Location</h3>
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3561.1276254560958!2d79.50567989999999!3d26.8040646!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399e07401ff913cf%3A0x2f640868470a53a9!2sShree%20mohan%20ayurved%20trust!5e0!3m2!1sen!2sin!4v1751095569834!5m2!1sen!2sin"
                    width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>

</section>

<!--Contact us end -->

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

<!--Footer-->
<?php include 'include/footer.php' ?>