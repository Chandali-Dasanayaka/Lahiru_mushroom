<?php
$page_title = "About Us";
include 'includes/header.php';
?>

<style>
    .about-hero {
        position: relative;
        background-image: url('assets/images/hero/About us mushroom.png');
        background-size: cover;
        background-position: center center;
        background-repeat: no-repeat;
        padding: 0;
        color: white;
        text-align: center;
        z-index: 1;
        min-height: 420px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .about-hero::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.55);
        z-index: 2;
    }
    .about-hero .container {
        position: relative;
        z-index: 3;
        width: 100%;
    }
    .about-hero h1,
    .about-hero p {
        position: relative;
        z-index: 4;
        color: #fff;
        text-shadow: 0 2px 16px rgba(0,0,0,0.4);
    }
    .about-hero .fade-in {
        padding: 6rem 0 2rem 0;
    }
    @media (min-width: 1200px) {
        .about-hero {
            min-height: 520px;
        }
        .about-hero .fade-in {
            padding-top: 7rem;
        }
    }
    @media (max-width: 992px) {
        .about-hero {
            min-height: 350px;
        }
        .about-hero .fade-in {
            padding-top: 4rem;
        }
    }
    @media (max-width: 768px) {
        .about-hero {
            min-height: 60vh !important;
        }
        .about-hero .fade-in {
            padding: 2rem 0 1rem 0 !important;
        }
        .about-hero h1 {
            font-size: 2rem !important;
            line-height: 1.2 !important;
            margin-bottom: 1rem !important;
        }
        .about-hero p {
            font-size: 1rem !important;
            line-height: 1.4 !important;
        }
    }
    @media (max-width: 576px) {
        .about-hero {
            min-height: 50vh !important;
        }
        .about-hero h1 {
            font-size: 1.8rem !important;
        }
        .about-hero .fade-in {
            padding: 1.5rem 0 0.5rem 0 !important;
        }
    }

    .timeline {
        position: relative;
        padding: 2rem 0;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 50%;
        top: 0;
        bottom: 0;
        width: 4px;
        background: var(--primary-color);
        transform: translateX(-50%);
    }
    
    .timeline-item {
        position: relative;
        margin-bottom: 3rem;
    }
    
    .timeline-item:nth-child(odd) .timeline-content {
        margin-right: calc(50% + 2rem);
        text-align: right;
    }
    
    .timeline-item:nth-child(even) .timeline-content {
        margin-left: calc(50% + 2rem);
        text-align: left;
    }
    
    .timeline-marker {
        position: absolute;
        left: 50%;
        top: 1rem;
        width: 20px;
        height: 20px;
        background: var(--primary-color);
        border: 4px solid white;
        border-radius: 50%;
        transform: translateX(-50%);
        box-shadow: 0 0 0 4px var(--light-green);
    }
    
    .timeline-content {
        background: rgba(30, 30, 30, 0.85);
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        color: #fff !important;
    }
    .timeline-content h5 {
        color: #7ac789 !important;
        font-weight: bold !important;
    }
    .timeline-content p {
        color: #fff !important;
    }

    .quality-card {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        height: 100%;
    }
    
    .quality-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    
    .quality-icon {
        width: 70px;
        height: 70px;
        background: var(--light-green);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 1.8rem;
        color: var(--primary-color);
    }
    
    .team-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    
    .team-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    
    .team-image {
        width: 100%;
        height: 250px;
        object-fit: cover;
    }
    
    @media (max-width: 768px) {
        .timeline::before {
            left: 2rem;
        }
        .timeline-item:nth-child(odd) .timeline-content,
        .timeline-item:nth-child(even) .timeline-content {
            margin-left: 4rem;
            margin-right: 0;
            text-align: left;
        }
        .timeline-marker {
            left: 2rem;
        }
    }

    .about-bg-section {
        position: relative;
        background: url('assets/images/about_bg.jpg') center center/cover no-repeat;
        z-index: 1;
    }
    .about-bg-section::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.65);
        z-index: 1;
    }
    .about-bg-section > .container {
        position: relative;
        z-index: 2;
    }
    .about-bg-section .accent-font,
    .about-bg-section .lead,
    .about-bg-section h2,
    .about-bg-section h5,
    .about-bg-section p {
        color: #fff !important;
        text-shadow: 0 1px 8px rgba(0,0,0,0.5);
    }
    
    /* Consistent paragraph styling for company story section */
    .company-story-content p {
        font-size: 1rem !important;
        line-height: 1.6 !important;
        margin-bottom: 1rem !important;
        font-weight: 400 !important;
    }
    
    .company-story-content .lead {
        font-size: 1rem !important;
        font-weight: 400 !important;
        line-height: 1.6 !important;
        margin-bottom: 1rem !important;
    }
    
    /* Change blue colors to green */
    .text-primary {
        color: var(--primary-color) !important;
    }
    
    .company-story-content h4.text-primary {
        color: var(--primary-color) !important;
    }
    
    .timeline-content h5.text-primary {
        color: var(--primary-color) !important;
    }
    
    .team-card .text-primary {
        color: var(--primary-color) !important;
    }
    
    .social-links .text-primary {
        color: var(--primary-color) !important;
    }
    
    /* Alternating section backgrounds */
    .section-white {
        background-color: #fff;
    }
    
    .section-light-green {
        background-color: var(--light-green);
    }
</style>

<!-- About Hero -->
<section class="about-hero">
    <div class="container">
        <div class="fade-in">
            <h1 class="accent-font display-4 mb-4">Our Story</h1>
            <p class="lead">Cultivating excellence in mushroom farming since 2010</p>
        </div>
    </div>
</section>

<!-- Company Story -->
<section class="section-padding section-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 order-lg-2 fade-in company-story-content">
                <div class="text-center">
                    <h2 class="accent-font mb-4">From Passion to Excellence</h2>
                </div>
                <p class="lead">Lahiru Food Products began as a small family venture in 2010, driven by our passion for sustainable agriculture and providing healthy, organic food to our community.</p>
                <p>What started as a small mushroom cultivation project in our backyard has now grown into one of Sri Lanka's most trusted suppliers of premium quality mushrooms. Our founder, Mr. Lahiru Perera, recognized the growing demand for organic, locally-grown produce and decided to specialize in mushroom cultivation.</p>
                <p>Today, we operate from a modern 5-acre facility in Kandy, employing sustainable farming practices and cutting-edge technology to ensure consistent quality and supply. Our commitment to organic farming, customer satisfaction, and environmental responsibility remains at the heart of everything we do.</p>
                <div class="mt-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="text-center p-3 bg-light-green rounded">
                                <h4 class="text-primary mb-1">14+</h4>
                                <small>Years Experience</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-3 bg-light-green rounded">
                                <h4 class="text-primary mb-1">500+</h4>
                                <small>Happy Customers</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 order-lg-1 fade-in">
                <img src="assets/images/about1.jpg" alt="Our Farm" class="img-fluid rounded-3 shadow">
            </div>
        </div>
    </div>
</section>

<!-- Farm to Fork Process -->
<section class="section-padding section-light-green about-bg-section">
    <div class="container">
        <div class="text-center mb-5 fade-in">
            <h2 class="accent-font">Farm to Fork Process</h2>
            <p class="lead">Our journey from cultivation to your table</p>
        </div>
        <div class="timeline">
            <div class="timeline-item fade-in">
                <div class="timeline-marker"></div>
                <div class="timeline-content">
                    <h5 class="text-primary">Seed Preparation</h5>
                    <p>We start with premium quality mushroom spawn, carefully prepared in our sterile laboratory conditions to ensure optimal growth.</p>
                </div>
            </div>
            <div class="timeline-item fade-in">
                <div class="timeline-marker"></div>
                <div class="timeline-content">
                    <h5 class="text-primary">Organic Cultivation</h5>
                    <p>Our mushrooms are grown in controlled environments using 100% organic substrates, without any chemicals or artificial additives.</p>
                </div>
            </div>
            <div class="timeline-item fade-in">
                <div class="timeline-marker"></div>
                <div class="timeline-content">
                    <h5 class="text-primary">Quality Monitoring</h5>
                    <p>Each batch is carefully monitored for quality, size, and nutritional content throughout the growth cycle by our expert team.</p>
                </div>
            </div>
            <div class="timeline-item fade-in">
                <div class="timeline-marker"></div>
                <div class="timeline-content">
                    <h5 class="text-primary">Fresh Harvesting</h5>
                    <p>Mushrooms are hand-picked at peak freshness, typically in the early morning hours when moisture content is optimal.</p>
                </div>
            </div>
            <div class="timeline-item fade-in">
                <div class="timeline-marker"></div>
                <div class="timeline-content">
                    <h5 class="text-primary">Quality Packaging</h5>
                    <p>Immediate packaging in food-grade containers with proper ventilation to maintain freshness during transport.</p>
                </div>
            </div>
            <div class="timeline-item fade-in">
                <div class="timeline-marker"></div>
                <div class="timeline-content">
                    <h5 class="text-primary">Fresh Delivery</h5>
                    <p>Same-day delivery to ensure you receive the freshest mushrooms, maintaining the cold chain throughout transport.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quality Assurance -->
<section class="section-padding section-white">
    <div class="container">
        <div class="text-center mb-5 fade-in">
            <h2 class="accent-font">Our Quality Commitment</h2>
            <p class="lead">What makes our mushrooms exceptional</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-3 col-md-6 fade-in">
                <div class="quality-card">
                    <div class="quality-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h6>Organic Certified</h6>
                    <p>All our products are certified organic by recognized authorities.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in">
                <div class="quality-card">
                    <div class="quality-icon">
                        <i class="fas fa-microscope"></i>
                    </div>
                    <h6>Lab Tested</h6>
                    <p>Regular laboratory testing ensures safety and nutritional quality.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in">
                <div class="quality-card">
                    <div class="quality-icon">
                        <i class="fas fa-temperature-low"></i>
                    </div>
                    <h6>Cold Chain</h6>
                    <p>Maintained cold chain from harvest to delivery preserves freshness.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in">
                <div class="quality-card">
                    <div class="quality-icon">
                        <i class="fas fa-recycle"></i>
                    </div>
                    <h6>Sustainable</h6>
                    <p>Eco-friendly packaging and sustainable farming practices.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Members -->
<section class="section-padding section-light-green">
    <div class="container">
        <div class="text-center mb-5 fade-in">
            <h2 class="accent-font">Meet Our Team</h2>
            <p class="lead">The passionate people behind our success</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6 fade-in">
                <div class="team-card">
                    <img src="assets/images/ceo.jpg" alt="Lahiru Perera" class="team-image">
                    <div class="p-4 text-center">
                        <h5>Lahiru Perera</h5>
                        <p class="text-primary mb-2">Founder & CEO</p>
                        <p class="small">With over 15 years in agriculture, Lahiru pioneered organic mushroom cultivation in the region.</p>
                        <div class="social-links">
                            <a href="#" class="text-primary me-2"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="text-primary"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fade-in">
                <div class="team-card">
                    <img src="assets/images/quality.jpg" alt="Dr. Priya Weerasinghe" class="team-image">
                    <div class="p-4 text-center">
                        <h5>Dr. Priya Weerasinghe</h5>
                        <p class="text-primary mb-2">Head of Quality Control</p>
                        <p class="small">PhD in Agriculture, ensuring our products meet the highest quality and safety standards.</p>
                        <div class="social-links">
                            <a href="#" class="text-primary me-2"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="text-primary"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fade-in">
                <div class="team-card">
                    <img src="assets/images/production.jpg" alt="Kamal Silva" class="team-image">
                    <div class="p-4 text-center">
                        <h5>Kamal Silva</h5>
                        <p class="text-primary mb-2">Production Manager</p>
                        <p class="small">Oversees daily operations and ensures optimal growing conditions for all mushroom varieties.</p>
                        <div class="social-links">
                            <a href="#" class="text-primary me-2"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="text-primary"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<?php include 'includes/footer.php'; ?>