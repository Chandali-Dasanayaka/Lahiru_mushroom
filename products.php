<?php
$page_title = "Products & Services";
include 'includes/functions.php';
$products = getAllProducts();
include 'includes/header.php';
?>

<style>
    .products-hero {
        position: relative;
        background-image: url('assets/images/hero/Products mushroom.png');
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
    .products-hero::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.55);
        z-index: 2;
    }
    .products-hero .container {
        position: relative;
        z-index: 3;
        width: 100%;
    }
    .products-hero h1,
    .products-hero p {
        position: relative;
        z-index: 4;
        color: #fff;
        text-shadow: 0 2px 16px rgba(0,0,0,0.4);
    }
    .products-hero .fade-in {
        padding: 6rem 0 2rem 0;
    }
    @media (min-width: 1200px) {
        .products-hero {
            min-height: 520px;
        }
        .products-hero .fade-in {
            padding-top: 7rem;
        }
    }
    @media (max-width: 992px) {
        .products-hero {
            min-height: 350px;
        }
        .products-hero .fade-in {
            padding-top: 4rem;
        }
    }
    @media (max-width: 768px) {
        .products-hero {
            min-height: 60vh !important;
        }
        .products-hero .fade-in {
            padding: 2rem 0 1rem 0 !important;
        }
        .products-hero h1 {
            font-size: 2rem !important;
            line-height: 1.2 !important;
            margin-bottom: 1rem !important;
        }
        .products-hero p {
            font-size: 1rem !important;
            line-height: 1.4 !important;
        }
    }
    @media (max-width: 576px) {
        .products-hero {
            min-height: 50vh !important;
        }
        .products-hero h1 {
            font-size: 1.8rem !important;
        }
        .products-hero .fade-in {
            padding: 1.5rem 0 0.5rem 0 !important;
        }
    }

    .filter-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        justify-content: center;
        margin-bottom: 3rem;
    }
    
    .filter-btn {
        background: white;
        border: 2px solid var(--primary-color);
        color: var(--primary-color);
        padding: 0.5rem 1.5rem;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .filter-btn:hover,
    .filter-btn.active {
        background: var(--primary-color);
        color: white;
        box-shadow: 0 5px 15px rgba(46, 139, 87, 0.3);
    }
    
    .product-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        height: 100%;
        margin-bottom: 2rem;
        display: flex;
        flex-direction: column;
    }
    
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    
    .product-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        background: var(--light-green);
        flex-shrink: 0;
    }
    
    .product-content {
        padding: 1.5rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    
    .product-content h5 {
        margin-bottom: 0.75rem;
        font-weight: 600;
    }
    
    .product-content p {
        color: #6c757d;
        margin-bottom: 1rem;
        flex-grow: 1;
        line-height: 1.5;
    }
    
    .product-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: auto;
        padding-top: 1rem;
    }
    
    .product-price {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--primary-color);
        margin: 0;
    }
    
    .product-category {
        display: inline-block;
        background: var(--light-green);
        color: var(--primary-color);
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 1rem;
    }
    
    .service-image {
        width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .service-content {
        padding-right: 2rem;
    }
    
    @media (max-width: 991px) {
        .service-content {
            padding-right: 0;
            margin-bottom: 2rem;
        }
    }
</style>

<!-- Products Hero -->
<section class="products-hero">
    <div class="container">
        <div class="fade-in">
            <h1 class="accent-font display-4 mb-4">Products & Services</h1>
            <p class="lead">Comprehensive mushroom solutions for all your needs</p>
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="section-padding">
    <div class="container">
        <!-- Category Filters -->
        <div class="filter-buttons fade-in">
            <button class="filter-btn active" data-filter="all">All Products</button>
            <button class="filter-btn" data-filter="fresh">Fresh Mushrooms</button>
            <button class="filter-btn" data-filter="dry">Dry Mushrooms</button>
            <button class="filter-btn" data-filter="pots">Growing Kits</button>
            <button class="filter-btn" data-filter="seeds">Seeds</button>
            <button class="filter-btn" data-filter="consulting">Consulting</button>
            <button class="filter-btn" data-filter="training">Training</button>
        </div>
        
        <!-- Products Grid -->
        <div class="row g-4" id="productsGrid">
            <?php foreach ($products as $product): ?>
            <div class="col-lg-4 col-md-6 product-item fade-in" data-category="<?php echo $product['category']; ?>">
                <div class="product-card">
                    <img src="assets/images/products/<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image" onerror="this.onerror=null;this.src='assets/images/placeholder.jpg';">
                    <div class="product-content">
                        <span class="product-category"><?php echo ucfirst($product['category']); ?></span>
                        <h5><?php echo htmlspecialchars($product['name']); ?></h5>
                        <p><?php echo htmlspecialchars($product['description']); ?></p>
                        <div class="product-footer">
                            <span class="product-price">Rs. <?php echo number_format($product['price'], 2); ?></span>
                            <button class="btn btn-outline-success btn-sm">View Details</button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Services Overview -->
<section class="section-padding bg-light-green">
    <div class="container">
        <div class="text-center mb-5 fade-in">
            <h2 class="accent-font">Our Services</h2>
            <p class="lead">Comprehensive mushroom cultivation solutions</p>
        </div>
        
        <div class="row g-5 mb-5">
            <div class="col-lg-6 fade-in">
                <div class="service-content">
                    <div class="d-flex mb-4">
                        <div class="flex-shrink-0">
                            <div style="width: 60px; height: 60px; background: var(--primary-color); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-chalkboard-teacher text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5>Training Programs</h5>
                            <p>Comprehensive mushroom cultivation training for beginners and commercial farmers. Learn from experienced professionals with hands-on practice.</p>
                        </div>
                    </div>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success me-2"></i>Basic cultivation techniques</li>
                        <li><i class="fas fa-check text-success me-2"></i>Commercial farming setup</li>
                        <li><i class="fas fa-check text-success me-2"></i>Quality control methods</li>
                        <li><i class="fas fa-check text-success me-2"></i>Marketing strategies</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6 fade-in">
                <img src="assets/images/service1.jpg" alt="Mushroom Training Programs" class="service-image" onerror="this.onerror=null;this.src='assets/images/hero/Products mushroom.png';">
            </div>
        </div>
        
        <div class="row g-5">
            <div class="col-lg-6 fade-in">
                <div class="service-content">
                    <div class="d-flex mb-4">
                        <div class="flex-shrink-0">
                            <div style="width: 60px; height: 60px; background: var(--primary-color); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-handshake text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5>Consulting Services</h5>
                            <p>Expert consultation for setting up mushroom farms, optimizing production, and solving cultivation challenges.</p>
                        </div>
                    </div>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success me-2"></i>Farm setup planning</li>
                        <li><i class="fas fa-check text-success me-2"></i>Production optimization</li>
                        <li><i class="fas fa-check text-success me-2"></i>Problem diagnosis</li>
                        <li><i class="fas fa-check text-success me-2"></i>Business planning</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6 fade-in">
                <img src="assets/images/service2.jpg" alt="Mushroom Consulting Services" class="service-image" onerror="this.onerror=null;this.src='assets/images/hero/Products mushroom.png';">
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const productItems = document.querySelectorAll('.product-item');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');
            
            const filterValue = this.getAttribute('data-filter');
            
            productItems.forEach(item => {
                if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
                    item.style.display = 'block';
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'translateY(0)';
                    }, 100);
                } else {
                    item.style.opacity = '0';
                    item.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        item.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>