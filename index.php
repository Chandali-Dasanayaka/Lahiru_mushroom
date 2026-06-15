<?php
$page_title = "Home";
include 'includes/functions.php';
$testimonials = getTestimonials();
include 'includes/header.php';
?>
<style>
    .hero-section {
        background-image: url('assets/images/hero/hero7.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        position: relative;
    }

    .hero-content {
        position: absolute;
        top: 50%;
        left: 0;
        transform: translateY(-50%);
        z-index: 2;
        max-width: 700px;
        text-align: left;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        justify-content: center;
        /* Remove margin auto for left align */
        margin-left: 0;
        margin-right: 0;
    }

    .hero-buttons .btn {
        transition: all 0.3s ease;
    }

    .hero-buttons .btn:hover {
        transform: translateY(-2px);
    }

    @media (min-width: 992px) {
        .hero-content {
            margin-top: 0;
        }
    }
    @media (max-width: 768px) {
        .hero-section {
            min-height: 60vh !important;
        }
        .hero-content {
            position: static;
            transform: none;
            margin-top: 1rem;
            margin-left: 0;
            margin-right: 0;
            text-align: left;
            align-items: flex-start;
            padding: 1rem 0;
        }
        .hero-content h1 {
            font-size: 2rem !important;
            line-height: 1.2;
            margin-bottom: 1rem;
        }
        .hero-content p {
            font-size: 1rem !important;
            line-height: 1.4;
            margin-bottom: 1.5rem;
        }
        .hero-buttons {
            width: 100%;
        }
        .hero-buttons .btn {
            width: 100%;
            margin-bottom: 0.5rem;
            margin-right: 0 !important;
        }
    }
    
    @media (max-width: 576px) {
        .hero-section {
            min-height: 50vh !important;
        }
        .hero-content h1 {
            font-size: 1.8rem !important;
        }
        .hero-content {
            padding: 0.5rem 0;
        }
    }

    .feature-card {
        background: #d1c7baff;
        border-radius: 15px;
        padding: 2rem;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        height: 100%;
    }
    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    .feature-icon {
        width: 80px;
        height: 80px;
        background: #f0ebe5;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2rem;
        color: var(--primary-color);
    }
    .product-category-card {
        background: var(--light-green);
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        min-height: 450px;
    }
    .product-category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    .product-category-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        transition: transform 0.3s ease, filter 0.3s ease;
        flex-shrink: 0;
    }
    .product-category-card:hover img {
        transform: scale(1.05);
        filter: brightness(1.1);
    }
    .product-category-card .card-content {
        padding: 1.5rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 200px;
    }
    .product-category-card .card-content h5 {
        margin-bottom: 1rem;
        font-weight: 600;
        font-size: 1.25rem;
        line-height: 1.3;
        min-height: 2.6rem;
        display: flex;
        align-items: center;
    }
    .product-category-card .card-content p {
        margin-bottom: 1.5rem;
        flex-grow: 1;
        color: #6c757d;
        line-height: 1.6;
        font-size: 0.95rem;
        min-height: 4.8rem;
        display: flex;
        align-items: flex-start;
    }
    .product-category-card .card-content .btn {
        margin-top: auto;
        align-self: flex-start;
        width: 100%;
        text-align: center;
        background-color: transparent;
        border: 2px solid var(--primary-color);
        color: var(--primary-color);
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .product-category-card .card-content .btn:hover {
        background-color: var(--primary-color);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(46, 139, 87, 0.3);
    }
    
    /* Testimonials Section with Background and Overlay */
    .testimonials-bg-section {
        position: relative;
        background: url('assets/images/Testimonials_bg.jpg') center center/cover no-repeat;
        z-index: 1;
    }
    .testimonials-bg-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.6);
        z-index: 2;
    }
    .testimonials-bg-content {
        position: relative;
        z-index: 3;
    }
    .testimonials-bg-content .accent-font,
    .testimonials-bg-content .lead,
    .testimonials-bg-content h2,
    .testimonials-bg-content p {
        color: #fff !important;
        text-shadow: 0 2px 8px rgba(0,0,0,0.3);
    }
    .testimonial-card {
        background: rgba(30,30,30,0.85);
        border-radius: 15px;
        padding: 2rem;
        margin: 0.5rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        color: #fff !important;
        text-shadow: 0 1px 6px rgba(0,0,0,0.4);
    }
    .testimonial-card .lead {
        color: #fff !important;
        font-weight: 500;
        text-shadow: 0 1px 6px rgba(0,0,0,0.4);
    }
    .testimonial-card h6 {
        color: #7ac789 !important;
        font-weight: bold !important;
        text-shadow: 0 1px 6px rgba(0,0,0,0.4);
    }
    .testimonial-card .star-rating {
        color: #ffe066 !important;
        text-shadow: 0 1px 6px rgba(0,0,0,0.4);
    }
    .testimonial-card small {
        color: #eaeaea !important;
        text-shadow: 0 1px 6px rgba(0,0,0,0.4);
    }
    .star-rating {
        color: var(--accent-color);
        margin-bottom: 1rem;
    }
    .cta-section {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        border-radius: 20px;
        padding: 3rem;
        text-align: center;
    }
    @media (max-width: 768px) {
        .hero-content {
            position: static;
            transform: none;
            margin-top: 2rem;
            margin-left: 0;
            margin-right: 0;
            text-align: left;
            align-items: flex-start;
        }
        .hero-content h1 {
            font-size: 2.5rem;
        }
        .hero-content p {
            font-size: 1rem;
        }
        .testimonial-card {
            padding: 1rem;
        }
    }
    .featured-product-images-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 1.5rem;
        margin-bottom: 2rem;
        margin-top: 2rem;
    }
    .featured-product-img-box {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 6px 18px rgba(0,0,0,0.10);
        background: #fff;
        transition: transform 0.3s cubic-bezier(.4,2,.3,1), box-shadow 0.3s cubic-bezier(.4,2,.3,1);
        width: 210px;
        height: 180px;
        position: relative;
    }
    .featured-product-img-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.4s cubic-bezier(.4,2,.3,1), filter 0.4s cubic-bezier(.4,2,.3,1);
    }
    .featured-product-img-box:hover {
        transform: translateY(-12px) scale(1.07);
        box-shadow: 0 14px 38px rgba(0,0,0,0.18);
        z-index: 2;
    }
    .featured-product-img-box:hover img {
        filter: brightness(1.1) saturate(1.2);
        transform: scale(1.08);
    }

    /* Add alternating background colors to sections */
    .bg-white {
        background-color: #fff !important;
    }
    .bg-light-green {
        background-color: var(--light-green) !important;
    }
    
    /* Override Bootstrap's bg-light for better contrast */
    .section-bg-light-green {
        background-color: #e8f5e8 !important;
    }
</style>


<!-- Hero Section -->
<section class="hero-section position-relative">
    <div class="container position-relative" style="min-height: 100vh;">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-6 col-12">
                <div class="hero-content text-white">
                    <h1 class="display-4 fw-bold mb-4">Fresh & Organic Mushrooms</h1>
                    <p class="lead mb-4">Experience the finest quality mushrooms and food products from <br>Lahiru Food Products. Grown with care, delivered with love.</p>
                    <div class="hero-buttons d-flex flex-column flex-sm-row">
                        <a href="products.php" class="btn btn-success btn-lg me-sm-3 mb-2 mb-sm-0">Our Products</a>
                        <a href="contact.php" class="btn btn-outline-light btn-lg">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Featured Product Categories -->
<section class="section-padding section-bg-light-green">
    <div class="container">
        <div class="text-center mb-5 fade-in">
            <h2 class="accent-font">Our Premium Product Range</h2>
            <p class="lead">Discover our carefully cultivated mushroom varieties</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6 fade-in">
                <div class="product-category-card">
                    <img src="assets/images/fresh_mushrooms.jpg" alt="Fresh Mushrooms">
                    <div class="card-content">
                        <h5>Fresh Mushrooms</h5>
                        <p>Daily harvested, premium quality fresh mushrooms including abalone and oyster varieties.</p>
                        <a href="products.php#fresh" class="btn btn-outline-primary">View Products</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fade-in">
                <div class="product-category-card">
                    <img src="assets/images/dried_mushrooms.jpg" alt="Dried Mushrooms">
                    <div class="card-content">
                        <h5>Dried Mushrooms</h5>
                        <p>Naturally dried mushrooms perfect for soups, curries, and long-term storage.</p>
                        <a href="products.php#dry" class="btn btn-outline-primary">View Products</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fade-in">
                <div class="product-category-card">
                    <img src="assets/images/mushroom_train.jpg" alt="Growing Kits">
                    <div class="card-content">
                        <h5>Growing Kits & Training</h5>
                        <p>Complete mushroom cultivation solutions including kits, seeds, and expert training.</p>
                        <a href="products.php#kits" class="btn btn-outline-primary">View Products</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="text-center mb-5 fade-in">
            <h2 class="accent-font">Why Choose Lahiru Food Products?</h2>
            <p class="lead">Three key reasons that make us the preferred choice</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6 fade-in">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h5>100% Organic</h5>
                    <p>Our mushrooms are grown using completely organic methods without any chemicals or pesticides, ensuring pure and healthy products for your family.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fade-in">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h5>Fresh Daily Delivery</h5>
                    <p>We harvest and deliver fresh mushrooms daily, maintaining the cold chain to ensure you receive the freshest products at your doorstep.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fade-in">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h5>Expert Knowledge</h5>
                    <p>With over 10 years of experience in mushroom cultivation, we provide expert guidance and premium quality products you can trust.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials (with background image and overlay)-->
<section class="section-padding testimonials-bg-section">
    <div class="testimonials-bg-overlay"></div>
    <div class="container testimonials-bg-content">
        <div class="text-center mb-5 fade-in">
            <h2 class="accent-font">What Our Customers Say</h2>
            <p class="lead">Real feedback from our valued customers</p>
        </div>
        
        <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php foreach ($testimonials as $index => $testimonial): ?>
                <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="testimonial-card text-center">
                                <div class="star-rating mb-3">
                                    <?php for ($i = 0; $i < $testimonial['rating']; $i++): ?>
                                        <i class="fas fa-star"></i>
                                    <?php endfor; ?>
                                </div>
                                <p class="lead mb-4">"<?php echo htmlspecialchars($testimonial['message']); ?>"</p>
                                <h6><?php echo htmlspecialchars($testimonial['name']); ?></h6>
                                <small><?php echo htmlspecialchars($testimonial['position']); ?></small>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="py-5 section-bg-light-green">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Featured Products</h2>
            <p class="text-muted">Discover our premium mushroom products and services</p>
        </div>

        <!-- Static Images Row -->
        <div class="featured-product-images-row">
            <div class="featured-product-img-box">
                <img src="assets/images/featured1.jpg" alt="Featured Product 1">
            </div>
            <div class="featured-product-img-box">
                <img src="assets/images/featured2.jpg" alt="Featured Product 2">
            </div>
            <div class="featured-product-img-box">
                <img src="assets/images/featured3.jpg" alt="Featured Product 3">
            </div>
            <div class="featured-product-img-box">
                <img src="assets/images/featured4.jpg" alt="Featured Product 4">
            </div>
            <div class="featured-product-img-box">
                <img src="assets/images/featured5.jpg" alt="Featured Product 5">
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="products.php" class="btn btn-success btn-lg">View All Products</a>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="cta-section fade-in">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h3 class="accent-font mb-3 text-center">Ready to Experience Premium Quality Mushrooms?</h3>
                    <p class="mb-0 text-center">Contact us today to place your order or learn more about our products and services.</p>
                </div>
                <div class="col-lg-4 text-center">
                    <a href="contact.php" class="btn btn-light btn-lg">Get In Touch</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Remove the custom active link styling script that was causing inconsistency
    // The CSS in header.php now handles all navbar styling consistently
});
</script>