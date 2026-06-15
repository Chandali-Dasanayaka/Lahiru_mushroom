<?php
$page_title = "Contact Us";
include 'includes/functions.php';

$success_message = '';
$error_message = '';

if ($_POST) {
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $subject = sanitizeInput($_POST['subject']);
    $message = sanitizeInput($_POST['message']);
    
    // Validation
    if (!empty($name) && !empty($email) && !empty($subject) && !empty($message)) {
        if (validateEmail($email)) {
            if (saveContactMessage($name, $email, $subject, $message)) {
                $success_message = "Thank you for your message! We'll get back to you soon.";
            } else {
                $error_message = "Sorry, there was an error sending your message. Please try again.";
            }
        } else {
            $error_message = "Please enter a valid email address.";
        }
    } else {
        $error_message = "Please fill in all required fields.";
    }
}

include 'includes/header.php';
?>

<style>
    .contact-hero {
        position: relative;
        background-image: url('assets/images/hero/Contact us mushrooms.png');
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
    .contact-hero::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.55);
        z-index: 2;
    }
    .contact-hero .container {
        position: relative;
        z-index: 3;
        width: 100%;
    }
    .contact-hero h1,
    .contact-hero p {
        position: relative;
        z-index: 4;
        color: #fff;
        text-shadow: 0 2px 16px rgba(0,0,0,0.4);
    }
    .contact-hero .fade-in {
        padding: 6rem 0 2rem 0;
    }
    @media (min-width: 1200px) {
        .contact-hero {
            min-height: 520px;
        }
        .contact-hero .fade-in {
            padding-top: 7rem;
        }
    }
    @media (max-width: 992px) {
        .contact-hero {
            min-height: 350px;
        }
        .contact-hero .fade-in {
            padding-top: 4rem;
        }
    }
    @media (max-width: 768px) {
        .contact-hero {
            min-height: 60vh !important;
        }
        .contact-hero .fade-in {
            padding: 2rem 0 1rem 0 !important;
        }
        .contact-hero h1 {
            font-size: 2rem !important;
            line-height: 1.2 !important;
            margin-bottom: 1rem !important;
        }
        .contact-hero p {
            font-size: 1rem !important;
            line-height: 1.4 !important;
        }
    }
    @media (max-width: 576px) {
        .contact-hero {
            min-height: 50vh !important;
        }
        .contact-hero h1 {
            font-size: 1.8rem !important;
        }
        .contact-hero .fade-in {
            padding: 1.5rem 0 0.5rem 0 !important;
        }
    }
    
    .contact-card {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        height: 100%;
    }
    
    .contact-info-item {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
        padding: 1rem;
        background: var(--light-green);
        border-radius: 10px;
        transition: all 0.3s ease;
    }
    
    .contact-info-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .contact-icon {
        width: 50px;
        height: 50px;
        background: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        margin-right: 1rem;
        flex-shrink: 0;
    }
    
    .form-control {
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }
    
    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(46, 139, 87, 0.25);
    }
    
    .social-card {
        background: rgba(0, 0, 0, 0.7);
        border-radius: 15px;
        padding: 2rem;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }
    
    .social-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        background: rgba(0, 0, 0, 0.8);
    }
    
    .social-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 1.5rem;
        color: white;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .social-icon.facebook { background: #3b5998; }
    .social-icon.instagram { background: #e4405f; }
    .social-icon.twitter { background: #1da1f2; }
    .social-icon.youtube { background: #ff0000; }
    
    .social-icon:hover {
        transform: scale(1.1);
        color: white;
    }
    
    .map-container {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .social-media-section {
        color: white;
    }
    
    .social-media-section h2,
    .social-media-section p,
    .social-media-section .lead {
        color: white !important;
    }
    
    .social-card h6 {
        color: white !important;
        font-weight: 600;
    }
    
    .social-card p {
        color: rgba(255, 255, 255, 0.8) !important;
    }
    
    .btn-primary {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }
    
    .btn-primary:hover {
        background-color: #2d7d5a;
        border-color: #2d7d5a;
    }
    
    .btn-primary:focus {
        box-shadow: 0 0 0 0.2rem rgba(46, 139, 87, 0.25);
    }
</style>

<!-- Contact Hero -->
<section class="contact-hero">
    <div class="container">
        <div class="fade-in">
            <h1 class="accent-font display-4 mb-4">Contact Us</h1>
            <p class="lead">Get in touch with us for orders, inquiries, or support</p>
        </div>
    </div>
</section>

<!-- Contact Form & Info -->
<section class="section-padding">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8 fade-in">
                <div class="contact-card">
                    <h3 class="accent-font mb-4">Send us a Message</h3>
                    
                    <?php if ($success_message): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($error_message): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" id="contactForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Full Name *</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="col-12">
                                <label for="subject" class="form-label">Subject *</label>
                                <input type="text" class="form-control" id="subject" name="subject" required>
                            </div>
                            <div class="col-12">
                                <label for="message" class="form-label">Message *</label>
                                <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane me-2"></i>Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="col-lg-4 fade-in">
                <div class="contact-card">
                    <h4 class="accent-font mb-4">Get in Touch</h4>
                    
                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Address</h6>
                            <p class="mb-0 text-muted">123 Farm Road<br>Kandy, Sri Lanka 20000</p>
                        </div>
                    </div>
                    
                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Phone</h6>
                            <p class="mb-0 text-muted">+94 77 123 4567<br>+94 81 234 5678</p>
                        </div>
                    </div>
                    
                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Email</h6>
                            <p class="mb-0 text-muted">info@lahirufoodproducts.lk<br>orders@lahirufoodproducts.lk</p>
                        </div>
                    </div>
                    
                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Business Hours</h6>
                            <p class="mb-0 text-muted">Mon - Sat: 8:00 AM - 6:00 PM<br>Sunday: Closed</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Google Maps -->
<section class="section-padding bg-light-green">
    <div class="container">
        <div class="text-center mb-5 fade-in">
            <h2 class="accent-font">Find Us</h2>
            <p class="lead">Visit our farm and see our cultivation process</p>
        </div>
        
        <div class="map-container fade-in">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.5986926023357!2d80.6337!3d7.2906!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae3662e0c1e9e0b%3A0x7c8c4b4c4b4c4b4c!2sKandy%2C%20Sri%20Lanka!5e0!3m2!1sen!2sus!4v1620000000000!5m2!1sen!2sus" 
                width="100%" 
                height="400" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>

<!-- Social Media -->
<section class="section-padding social-media-section" style="position:relative; background-image:url('assets/images/contact_bg.jpg'); background-size:cover; background-position:center center;">
    <div style="position:absolute;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.55);z-index:1;"></div>
    <div class="container" style="position:relative;z-index:2;">
        <div class="text-center mb-5 fade-in">
            <h2 class="accent-font" style="color: white;">Follow Us</h2>
            <p class="lead" style="color: white;">Stay connected for updates, recipes, and tips</p>
        </div>
        
        <div class="row g-4 justify-content-center">
            <div class="col-lg-3 col-md-6 fade-in">
                <div class="social-card">
                    <a href="#" class="social-icon facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <h6>Facebook</h6>
                    <p class="text-muted">Follow for daily updates and recipes</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 fade-in">
                <div class="social-card">
                    <a href="#" class="social-icon instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <h6>Instagram</h6>
                    <p class="text-muted">Beautiful photos of our fresh produce</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 fade-in">
                <div class="social-card">
                    <a href="#" class="social-icon youtube">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <h6>YouTube</h6>
                    <p class="text-muted">Cultivation tutorials and cooking videos</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Form validation
document.getElementById('contactForm').addEventListener('submit', function(e) {
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const subject = document.getElementById('subject').value.trim();
    const message = document.getElementById('message').value.trim();
    
    if (!name || !email || !subject || !message) {
        e.preventDefault();
        alert('Please fill in all required fields.');
        return false;
    }
    
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        e.preventDefault();
        alert('Please enter a valid email address.');
        return false;
    }
});
</script>

<?php include 'includes/footer.php'; ?>