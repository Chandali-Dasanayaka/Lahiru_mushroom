<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Lahiru Food Products</title>
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Open+Sans:wght@300;400;600&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #2E8B57;
            --secondary-color: #8B4513;
            --accent-color: #DAA520;
            --bg-color: #FDFDF6;
            --header-footer-color: #333333;
            --text-color: #333333;
            --light-green: #E8F5E8;
            --navbar-height: 60px;
        }
        
        body {
            font-family: 'Open Sans', sans-serif;
            color: var(--text-color);
            background-color: var(--bg-color);
            line-height: 1.6;
            padding-top: var(--navbar-height);
            margin: 0 !important;
            padding-bottom: 0 !important;
        }
        
        /* Override padding for pages with hero sections */
        .has-hero {
            padding-top: 0 !important;
        }
        
        /* Remove all gaps between sections and footer */
        .container, .container-fluid {
            margin-bottom: 0 !important;
        }
        
        section {
            padding: 3rem 0;
            margin-bottom: 2rem;
        }
        
        .hero-section {
            padding-top: 0;
            margin-bottom: 0 !important;
        }
        
        /* Remove main content padding */
        .main-content {
            padding-top: 1.5rem;
            margin-bottom: 0 !important;
        }
        
        /* Remove row spacing */
        .row + .row {
            margin-top: 1.5rem;
        }
        
        .card {
            margin-bottom: 1.5rem;
        }
        
        /* Fix for pages without hero sections */
        .page-header {
            padding: 4rem 0 3rem 0;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            margin-bottom: 3rem;
        }
        
        /* Section padding with proper spacing */
        .section-padding {
            padding: 3rem 0 !important;
            margin-bottom: 2rem !important;
        }
        
        /* Only last sections should have no bottom margin */
        section:last-of-type,
        .section-padding:last-of-type {
            margin-bottom: 0 !important;
        }
        
        /* CTA sections should maintain spacing */
        .cta-section {
            margin-bottom: 2rem !important;
        }
        
        /* Remove any bottom spacing from main content areas only when directly before footer */
        main section:last-child {
            margin-bottom: 0 !important;
        }
        
        /* Mobile hero section fixes */
        @media (max-width: 768px) {
            .hero-section,
            .about-hero,
            .products-hero,
            .blogs-hero,
            .contact-hero {
                min-height: 60vh !important;
                padding: 0 !important;
            }
            
            .hero-section .fade-in,
            .about-hero .fade-in,
            .products-hero .fade-in,
            .blogs-hero .fade-in,
            .contact-hero .fade-in {
                padding: 2rem 0 1rem 0 !important;
            }
            
            .hero-section h1,
            .about-hero h1,
            .products-hero h1,
            .blogs-hero h1,
            .contact-hero h1 {
                font-size: 2rem !important;
                line-height: 1.2 !important;
                margin-bottom: 1rem !important;
            }
            
            .hero-section p,
            .about-hero p,
            .products-hero p,
            .blogs-hero p,
            .contact-hero p {
                font-size: 1rem !important;
                line-height: 1.4 !important;
            }
        }
        
        @media (max-width: 576px) {
            .hero-section,
            .about-hero,
            .products-hero,
            .blogs-hero,
            .contact-hero {
                min-height: 50vh !important;
            }
            
            .hero-section h1,
            .about-hero h1,
            .products-hero h1,
            .blogs-hero h1,
            .contact-hero h1 {
                font-size: 1.8rem !important;
            }
        }
        
        /* Footer fixes */
        footer {
            margin-top: 0 !important;
            padding-bottom: 0 !important;
        }
        
        html, body {
            height: 100%;
            margin: 0 !important;
            padding: 0;
        }
        
        .wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin: 0 !important;
            padding: 0 !important;
        }
        
        main {
            flex: 1;
            margin: 0 !important;
            padding: 0 !important;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
        }
        .accent-font {
            font-family: 'Playfair Display', serif;
        }

        .navbar {
            background: transparent !important;
            transition: all 0.35s ease;
            padding: 0.5rem 0;
            box-shadow: none;
            min-height: var(--navbar-height);
            z-index: 1050;
        }
        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            padding: 0.25rem 0;
        }
        
        /* For non-hero pages, make navbar always visible */
        .no-hero .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            padding: 0.25rem 0;
        }
        
        .navbar .navbar-brand,
        .navbar-nav .nav-link {
            color: #fff !important;
            transition: all 0.3s ease;
        }
        .navbar.scrolled .navbar-brand,
        .navbar.scrolled .nav-link {
            color: var(--primary-color) !important;
        }
        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            font-weight: 700;
        }
        .navbar-nav .nav-link {
            color: #fff !important;
            font-weight: 500;
            margin: 0 0.5rem;
            background: transparent !important;
            position: relative;
        }
        
        /* Remove yellow accent - use white for all active/hover states */
        .navbar.scrolled .nav-link:hover,
        .navbar.scrolled .nav-link.active {
            color: var(--primary-color) !important;
        }
        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: #fff !important;
            transform: translateY(-2px);
            background: transparent !important;
        }
        
        /* For non-hero pages navbar styling */
        .no-hero .navbar .nav-link:hover,
        .no-hero .navbar .nav-link.active {
            color: var(--primary-color) !important;
        }
        
        .navbar-brand img {
            height: 35px !important;
            transition: transform 0.3s ease;
        }
        .navbar-brand:hover img {
            transform: scale(1.1);
        }
        .nav-link-custom {
            position: relative;
            transition: all 0.3s ease;
            padding: 0.5rem 0.75rem !important;
        }
        .nav-link-custom::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background-color: currentColor;
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        .nav-link-custom:hover::after,
        .nav-link-custom.active::after {
            width: 80%;
        }
        .nav-link-custom:hover,
        .nav-link-custom.active {
            background-color: transparent !important;
        }
        
        /* Override any conflicting styles */
        .navbar-nav .nav-link.active,
        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link:focus {
            background-color: transparent !important;
            color: #fff !important;
        }
        
        /* For scrolled navbar */
        .navbar.scrolled .nav-link.active,
        .navbar.scrolled .nav-link:hover,
        .navbar.scrolled .nav-link:focus {
            background-color: transparent !important;
            color: var(--primary-color) !important;
        }
        
        /* For no-hero pages */
        .no-hero .navbar .nav-link.active,
        .no-hero .navbar .nav-link:hover,
        .no-hero .navbar .nav-link:focus {
            background-color: transparent !important;
            color: var(--primary-color) !important;
        }
        
        .navbar .nav-link:focus,
        .navbar-toggler:focus,
        .navbar-toggler:active {
            outline: none !important;
            box-shadow: none !important;
        }
        
        /* Navbar toggler styling */
        .navbar-toggler {
            border: none;
            padding: 0.25rem 0.5rem;
        }
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
        .navbar.scrolled .navbar-toggler-icon,
        .no-hero .navbar .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%2846, 139, 87, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
        .navbar .container {
    padding-top: 13px;
    padding-bottom: 13px;
}

.navbar.scrolled .container {
    padding-top: 5px;
    padding-bottom: 5px;
}
        
        /* Mobile navbar responsive fixes */
        @media (max-width: 991.98px) {
            .navbar-collapse {
                text-align: center;
                margin-top: 1rem;
                padding-top: 1rem;
                border-top: 1px solid rgba(255,255,255,0.1);
            }
            
            .navbar-nav {
                align-items: center;
                width: 100%;
            }
            
            .navbar-nav .nav-item {
                width: 100%;
                margin: 0.25rem 0;
            }
            
            .navbar-nav .nav-link {
                text-align: center;
                padding: 0.75rem 1rem !important;
                margin: 0 !important;
                width: 100%;
                display: block;
            }
            
            .nav-link-custom {
                padding: 0.75rem 1rem !important;
            }
            
            .nav-link-custom::after {
                left: 50%;
                transform: translateX(-50%);
            }
            
            /* Mobile collapsed navbar background */
            .navbar.scrolled .navbar-collapse,
            .no-hero .navbar .navbar-collapse {
                border-top-color: rgba(46, 139, 87, 0.2);
            }
            
            /* Mobile text colors */
            .navbar-collapse .nav-link {
                color: #fff !important;
            }
            
            .navbar.scrolled .navbar-collapse .nav-link,
            .no-hero .navbar .navbar-collapse .nav-link {
                color: var(--primary-color) !important;
            }
            
            .navbar-collapse .nav-link:hover,
            .navbar-collapse .nav-link.active {
                color: #fff !important;
                background-color: rgba(255,255,255,0.1) !important;
                border-radius: 8px;
            }
            
            .navbar.scrolled .navbar-collapse .nav-link:hover,
            .navbar.scrolled .navbar-collapse .nav-link.active,
            .no-hero .navbar .navbar-collapse .nav-link:hover,
            .no-hero .navbar .navbar-collapse .nav-link.active {
                color: var(--primary-color) !important;
                background-color: rgba(46, 139, 87, 0.1) !important;
            }
        }
        
        /* Footer mobile responsive fixes */
        @media (max-width: 768px) {
            footer {
                text-align: center !important;
            }
            
            footer .container,
            footer .container-fluid {
                text-align: center !important;
            }
            
            footer .row {
                justify-content: center;
            }
            
            footer .col-lg-3,
            footer .col-lg-4,
            footer .col-lg-6,
            footer .col-md-6,
            footer .col-sm-6 {
                text-align: center !important;
                margin-bottom: 2rem;
            }
            
            footer h5,
            footer h6 {
                text-align: center !important;
                margin-bottom: 1rem;
            }
            
            footer p,
            footer ul,
            footer li {
                text-align: center !important;
            }
            
            footer ul {
                list-style: none;
                padding-left: 0 !important;
            }
            
            footer .social-links,
            footer .social-icons {
                justify-content: center !important;
                text-align: center !important;
            }
            
            footer .social-links a,
            footer .social-icons a {
                margin: 0 0.5rem;
            }
            
            /* Center footer navigation links */
            footer .nav {
                justify-content: center !important;
            }
            
            footer .nav-link {
                text-align: center !important;
            }
            
            /* Center contact info */
            footer .contact-info {
                text-align: center !important;
            }
            
            footer .contact-info i {
                margin-bottom: 0.5rem;
            }
            
            /* Center copyright text */
            footer .copyright,
            footer .text-muted {
                text-align: center !important;
            }
            
            /* Center any flex containers in footer */
            footer .d-flex {
                flex-direction: column !important;
                align-items: center !important;
                text-align: center !important;
            }
            
            footer .d-flex > * {
                margin-bottom: 0.5rem;
            }
        }
        
        /* Additional mobile footer fixes for smaller screens */
        @media (max-width: 576px) {
            footer {
                padding: 2rem 0 1rem 0;
            }
            
            footer .col-lg-3,
            footer .col-lg-4,
            footer .col-lg-6,
            footer .col-md-6,
            footer .col-sm-6 {
                margin-bottom: 1.5rem;
            }
            
            footer h5 {
                font-size: 1.1rem;
            }
            
            footer p,
            footer li {
                font-size: 0.9rem;
            }
            
            footer .social-links a,
            footer .social-icons a {
                margin: 0 0.25rem;
                font-size: 1.2rem;
            }
        }
        
        /* Scroll to Top Button */
        .scroll-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transform: translateY(15px);
            transition: all 0.3s ease;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            box-shadow: 0 4px 15px rgba(46, 139, 87, 0.3);
        }
        
        .scroll-to-top.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        .scroll-to-top:hover {
            background: var(--secondary-color);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(46, 139, 87, 0.4);
        }
        
        .scroll-to-top:active {
            transform: translateY(-1px);
        }
        
        /* Mobile responsive */
        @media (max-width: 768px) {
            .scroll-to-top {
                width: 45px;
                height: 45px;
                bottom: 20px;
                right: 20px;
                font-size: 1.1rem;
            }
        }
        
        @media (max-width: 576px) {
            .scroll-to-top {
                width: 40px;
                height: 40px;
                bottom: 15px;
                right: 15px;
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
            <div class="container">
                <!-- Logo Section -->
                <a class="navbar-brand d-flex align-items-center" href="index.php">
                    <img src="assets/images/logo.jpg" alt="Lahiru Food Products" height="40" class="me-2">
                    <span class="fw-bold">Lahiru Mushrooms</span>
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom <?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>" href="about.php">About Us</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>" href="products.php">Products & Services</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom <?php echo basename($_SERVER['PHP_SELF']) == 'blogs.php' ? 'active' : ''; ?>" href="blogs.php">Blogs & Recipes</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>" href="contact.php">Contact Us</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <main>
            <!-- Scroll to Top Button -->
            <button class="scroll-to-top" id="scrollToTop" aria-label="Scroll to top">
                <i class="fas fa-chevron-up"></i>
            </button>
            
            <!-- Navbar Scroll Script -->
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    var navbar = document.querySelector('.navbar');
                    var body = document.body;
                    var scrollToTopBtn = document.getElementById('scrollToTop');
                    
                    // Check for different types of hero sections
                    var heroSection = document.querySelector('.hero-section') || 
                                     document.querySelector('.about-hero') || 
                                     document.querySelector('.products-hero') || 
                                     document.querySelector('.blogs-hero') || 
                                     document.querySelector('.contact-hero');
                    
                    // Check if page has hero section
                    if (heroSection) {
                        body.classList.add('has-hero');
                    } else {
                        body.classList.add('no-hero');
                    }
                    
                    var threshold = 100;
                    
                    function onScroll() {
                        var scrollY = window.scrollY;
                        
                        // Navbar scroll effect
                        if (scrollY > threshold) {
                            navbar.classList.add('scrolled');
                        } else {
                            navbar.classList.remove('scrolled');
                        }
                        
                        // Scroll to top button visibility
                        if (scrollY > 300) {
                            scrollToTopBtn.classList.add('show');
                        } else {
                            scrollToTopBtn.classList.remove('show');
                        }
                    }
                    
                    // Scroll to top functionality
                    scrollToTopBtn.addEventListener('click', function() {
                        window.scrollTo({
                            top: 0,
                            behavior: 'smooth'
                        });
                    });
                    
                    window.addEventListener('scroll', onScroll);
                    onScroll();
                });
            </script>
        </main>