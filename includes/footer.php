<!-- Footer -->
<footer class="text-white section-padding" style="background-color: var(--header-footer-color);">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="accent-font mb-3">Lahiru Food Products</h5>
                    <p>Premium quality mushrooms grown with care and passion. From our farm to your table, we ensure the freshest and most nutritious mushrooms for your family.</p>
                    <div class="social-links mt-3">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-youtube fa-lg"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-white-50 text-decoration-none">Home</a></li>
                        <li><a href="about.php" class="text-white-50 text-decoration-none">About</a></li>
                        <li><a href="products.php" class="text-white-50 text-decoration-none">Products</a></li>
                        <li><a href="blogs.php" class="text-white-50 text-decoration-none">Blogs</a></li>
                        <li><a href="contact.php" class="text-white-50 text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="mb-3">Products</h6>
                    <ul class="list-unstyled">
                        <li><a href="products.php#fresh" class="text-white-50 text-decoration-none">Fresh Mushrooms</a></li>
                        <li><a href="products.php#dry" class="text-white-50 text-decoration-none">Dried Mushrooms</a></li>
                        <li><a href="products.php#pots" class="text-white-50 text-decoration-none">Growing Kits</a></li>
                        <li><a href="products.php#consulting" class="text-white-50 text-decoration-none">Consulting</a></li>
                        <li><a href="products.php#training" class="text-white-50 text-decoration-none">Training</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="mb-3">Contact Info</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            45/A Mapamadulla,Kulugammana,Kandy.
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-phone me-2"></i>
                            +94 718491141
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-envelope me-2"></i>
                            lahirumushrooms@gmail.com
                        </li>
                        <li>
                            <i class="fas fa-clock me-2"></i>
                            Mon - Sat: 8:00 AM - 6:00 PM
                        </li>
                    </ul>
                </div>
            </div>
            
            <hr class="my-4">
            
            <div class="row align-items-center">
                <div class="col-md-12 text-center">
                    <p class="mb-0">&copy; 2024 Lahiru Food Products. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        // Fade in animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);
        
        // Observe all elements with fade-in class
        document.addEventListener('DOMContentLoaded', function() {
            const fadeElements = document.querySelectorAll('.fade-in');
            fadeElements.forEach(el => observer.observe(el));
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>

</html>