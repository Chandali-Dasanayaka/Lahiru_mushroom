<?php
$page_title = "Blogs";
include 'includes/header.php';
?>

<style>
    .blogs-hero {
        position: relative;
        background-image: url('assets/images/hero/Blogs mushrooms.png');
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
    .blogs-hero::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.55);
        z-index: 2;
    }
    .blogs-hero .container {
        position: relative;
        z-index: 3;
        width: 100%;
    }
    .blogs-hero h1,
    .blogs-hero p {
        position: relative;
        z-index: 4;
        color: #fff;
        text-shadow: 0 2px 16px rgba(0,0,0,0.4);
    }
    .blogs-hero .fade-in {
        padding: 6rem 0 2rem 0;
    }
    @media (min-width: 1200px) {
        .blogs-hero {
            min-height: 520px;
        }
        .blogs-hero .fade-in {
            padding-top: 7rem;
        }
    }
    @media (max-width: 992px) {
        .blogs-hero {
            min-height: 350px;
        }
        .blogs-hero .fade-in {
            padding-top: 4rem;
        }
    }
    @media (max-width: 768px) {
        .blogs-hero {
            min-height: 60vh !important;
        }
        .blogs-hero .fade-in {
            padding: 2rem 0 1rem 0 !important;
        }
        .blogs-hero h1 {
            font-size: 2rem !important;
            line-height: 1.2 !important;
            margin-bottom: 1rem !important;
        }
        .blogs-hero p {
            font-size: 1rem !important;
            line-height: 1.4 !important;
        }
    }
    @media (max-width: 576px) {
        .blogs-hero {
            min-height: 50vh !important;
        }
        .blogs-hero h1 {
            font-size: 1.8rem !important;
        }
        .blogs-hero .fade-in {
            padding: 1.5rem 0 0.5rem 0 !important;
        }
    }
    
    .blog-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        height: 100%;
    }
    
    .blog-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    
    .blog-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    
    .recipe-card {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    
    .recipe-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    
    .recipe-card .btn {
        margin-top: auto;
    }
    
    .recipe-meta {
        display: flex;
        gap: 1rem;
        margin-bottom: 1rem;
        font-size: 0.9rem;
        color: #666;
    }
    
    .recipe-meta span {
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    /* Health Benefits Modal styles */
    .health-benefits-modal .modal-content,
    .cultivation-modal .modal-content {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.07);
        padding: 2rem 1rem;
    }
    .health-benefits-section,
    .cultivation-section {
        text-align: center;
        padding: 2rem 1rem;
    }
    .health-benefits-title,
    .cultivation-title {
        font-size: 2rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }
    .health-benefits-subtitle,
    .cultivation-subtitle {
        color: #a0522d;
        font-size: 1.1rem;
        margin-bottom: 1rem;
    }
    .health-benefits-list,
    .cultivation-list {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
        margin-top: 2rem;
    }
    .health-benefits-left, .health-benefits-right,
    .cultivation-left, .cultivation-right {
        flex: 1 1 320px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 2rem;
        max-width: 370px;
    }
    .health-benefit-item, .cultivation-step-item {
        display: flex;
        align-items: center;
        gap: 1.2rem;
        text-align: left;
    }
    .health-benefit-number, .cultivation-step-number {
        background: #2e5f3e;
        color: #fff;
        font-weight: bold;
        font-size: 1.2rem;
        border-radius: 50%;
        width: 2.4rem;
        height: 2.4rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 0.5rem;
        flex-shrink: 0;
    }
    .health-benefit-content, .cultivation-step-content {
        flex: 1;
    }
    .health-benefit-content strong,
    .cultivation-step-content strong {
        display: block;
        font-size: 1.15rem;
        margin-bottom: 0.25rem;
        color: #2e5f3e;
    }
    .health-benefit-content p,
    .cultivation-step-content p {
        margin-bottom: 0;
        color: #666;
        font-size: 0.98rem;
    }
    .health-benefits-center,
    .cultivation-center {
        flex: 1 1 340px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-width: 300px;
        max-width: 350px;
        padding: 1rem 0;
    }
    .health-benefits-center img,
    .cultivation-center img {
        width: 100%;
        max-width: 260px;
        border-radius: 50%;
        margin-bottom: 1rem;
    }
    @media (max-width: 992px) {
        .health-benefits-list,
        .cultivation-list {
            flex-direction: column;
            gap: 1.5rem;
        }
        .health-benefits-left, .health-benefits-right, .health-benefits-center,
        .cultivation-left, .cultivation-right, .cultivation-center {
            max-width: 100%;
            min-width: unset;
        }
        .health-benefits-center img,
        .cultivation-center img {
            max-width: 220px;
        }
    }

    /* FAQ Section background styles */
    .faq-bg-section {
        position: relative;
        background: url('assets/images/faq_bg.jpg') center center/cover no-repeat;
        z-index: 1;
    }
    .faq-bg-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.7);
        z-index: 2;
    }
    .faq-bg-content {
        position: relative;
        z-index: 3;
        color: #fff;
    }
    .faq-bg-content .accordion-button,
    .faq-bg-content .accordion-body {
        background: transparent;
        color: #fff;
    }
    .faq-bg-content .accordion-button:not(.collapsed) {
        color: #fff;
        background: rgba(0,0,0,0.2);
    }
    .faq-bg-content .accordion-item {
        background: transparent;
        border: none;
    }
    .faq-bg-content .accordion-button {
        border-radius: 0 !important;
    }
    .faq-bg-content .accordion-button:focus {
        box-shadow: none;
    }
    .faq-bg-content .accordion-header {
        background: transparent;
    }
    .faq-bg-content .accordion-button::after {
        filter: brightness(0) invert(1);
    }
    .faq-bg-content .accent-font,
    .faq-bg-content .lead {
        color: #fff;
    }

    /* Section background colors */
    .bg-white {
        background-color: #ffffff !important;
    }
    
    .bg-light-green {
        background-color: #f8fff8 !important;
    }
    
    .section-separator {
        border-top: 1px solid #e8f5e8;
    }
</style>

<!-- Blogs Hero -->
<section class="blogs-hero">
    <div class="container">
        <div class="fade-in">
            <h1 class="accent-font display-4 mb-4">Blogs & Recipes</h1>
            <p class="lead">Discover the world of mushrooms through our insights and recipes</p>
        </div>
    </div>
</section>

<!-- Recipe Section -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="text-center mb-5 fade-in">
            <h2 class="accent-font">Delicious Mushroom Recipes</h2>
            <p class="lead">Explore creative ways to cook with our fresh mushrooms</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6 fade-in">
                <div class="recipe-card">
                    <img src="assets/images/stirfry.jpg" alt="Mushroom Stir Fry" class="img-fluid rounded mb-3">
                    <h5>Oyster Mushroom Stir Fry</h5>
                    <div class="recipe-meta">
                        <span><i class="fas fa-clock"></i> 15 mins</span>
                        <span><i class="fas fa-users"></i> 4 servings</span>
                        <span><i class="fas fa-fire"></i> Easy</span>
                    </div>
                    <p>A quick and healthy stir-fry featuring fresh oyster mushrooms with colorful vegetables and aromatic spices.</p>
                    <button class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#recipe1Modal">View Recipe</button>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 fade-in">
                <div class="recipe-card">
                    <img src="assets/images/creamy_mushroom.jpg" alt="Mushroom Curry" class="img-fluid rounded mb-3">
                    <h5>Creamy Abalone Mushroom Curry</h5>
                    <div class="recipe-meta">
                        <span><i class="fas fa-clock"></i> 30 mins</span>
                        <span><i class="fas fa-users"></i> 6 servings</span>
                        <span><i class="fas fa-fire"></i> Medium</span>
                    </div>
                    <p>Rich and creamy curry made with fresh abalone mushrooms and traditional Sri Lankan spices.</p>
                    <button class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#recipe2Modal">View Recipe</button>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 fade-in">
                <div class="recipe-card">
                    <img src="assets/images/mushroom-soup.jpg" alt="Mushroom Soup" class="img-fluid rounded mb-3">
                    <h5>Mixed Mushroom Soup</h5>
                    <div class="recipe-meta">
                        <span><i class="fas fa-clock"></i> 25 mins</span>
                        <span><i class="fas fa-users"></i> 4 servings</span>
                        <span><i class="fas fa-fire"></i> Easy</span>
                    </div>
                    <p>Hearty and nutritious soup combining different mushroom varieties for a rich, umami flavor.</p>
                    <button class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#recipe3Modal">View Recipe</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Blog Posts -->
<section class="section-padding bg-light-green section-separator">
    <div class="container">
        <div class="text-center mb-5 fade-in">
            <h2 class="accent-font">Latest Blog Posts</h2>
            <p class="lead">Stay updated with mushroom cultivation tips and health benefits</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-6 fade-in">
                <div class="blog-card">
                    <img src="assets/images/health.jpg" alt="Health Benefits" class="blog-image">
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <small class="text-success">Health & Nutrition</small>
                            <small class="text-muted">March 15, 2024</small>
                        </div>
                        <h5>Top 10 Health Benefits of Eating Mushrooms Daily</h5>
                        <p>Discover the incredible health benefits of incorporating mushrooms into your daily diet, from boosting immunity to supporting heart health.</p>
                        <a href="#" class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#healthBenefitsModal">Read More</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 fade-in">
                <div class="blog-card">
                    <img src="assets/images/mushroom-cultivation.jpg" alt="Cultivation Tips" class="blog-image">
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <small class="text-success">Cultivation</small>
                            <small class="text-muted">March 10, 2024</small>
                        </div>
                        <h5>Home Mushroom Cultivation: A Beginner's Guide</h5>
                        <p>Learn how to start your own mushroom garden at home with our comprehensive beginner's guide to mushroom cultivation.</p>
                        <a href="#" class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#cultivationModal">Read More</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 fade-in">
                <div class="blog-card">
                    <img src="assets/images/Mushrooms.jpg" alt="Mushroom Varieties" class="blog-image">
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <small class="text-success">Education</small>
                            <small class="text-muted">March 5, 2024</small>
                        </div>
                        <h5>Understanding Different Mushroom Varieties</h5>
                        <p>A comprehensive guide to different edible mushroom varieties, their characteristics, and best culinary uses.</p>
                        <a href="#" class="btn btn-outline-success btn-sm">Read More</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 fade-in">
                <div class="blog-card">
                    <img src="assets/images/store_mushroom.jpg" alt="Storage Tips" class="blog-image">
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <small class="text-success">Tips & Tricks</small>
                            <small class="text-muted">February 28, 2024</small>
                        </div>
                        <h5>How to Store Fresh Mushrooms for Maximum Freshness</h5>
                        <p>Essential tips for storing fresh mushrooms to maintain their quality, texture, and nutritional value for longer periods.</p>
                        <a href="#" class="btn btn-outline-success btn-sm">Read More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Health Benefits Modal -->
<div class="modal fade health-benefits-modal" id="healthBenefitsModal" tabindex="-1" aria-labelledby="healthBenefitsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title health-benefits-title" id="healthBenefitsModalLabel">Health Benefits</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body health-benefits-section pt-0">
        <div class="health-benefits-subtitle">GMO-free organic products for healthy living</div>
        <div class="health-benefits-list">
          <div class="health-benefits-left">
            <div class="health-benefit-item">
              <span class="health-benefit-number">1</span>
              <div class="health-benefit-content">
                <strong>Kicks Up Your Metabolism</strong>
                <p>Praesent vestibulum molestie lacus.<br>Aenean nonummy hendrerazellus portusce.</p>
              </div>
            </div>
            <div class="health-benefit-item">
              <span class="health-benefit-number">3</span>
              <div class="health-benefit-content">
                <strong>Boosts Your Immune System</strong>
                <p>Praesent vestibulum molestie lacus.<br>Aenean nonummy hendrerazellus portusce.</p>
              </div>
            </div>
            <div class="health-benefit-item">
              <span class="health-benefit-number">5</span>
              <div class="health-benefit-content">
                <strong>Gives You Antioxidants</strong>
                <p>Praesent vestibulum molestie lacus.<br>Aenean nonummy hendrerazellus portusce.</p>
              </div>
            </div>
          </div>
          <div class="health-benefits-center">
            <img src="assets/images/health.jpg" alt="Mushrooms" />
          </div>
          <div class="health-benefits-right">
            <div class="health-benefit-item">
              <span class="health-benefit-number">2</span>
              <div class="health-benefit-content">
                <strong>Increases Your Vitamin D</strong>
                <p>Praesent vestibulum molestie lacus.<br>Aenean nonummy hendrerazellus portusce.</p>
              </div>
            </div>
            <div class="health-benefit-item">
              <span class="health-benefit-number">4</span>
              <div class="health-benefit-content">
                <strong>Good for Your Bladder</strong>
                <p>Praesent vestibulum molestie lacus.<br>Aenean nonummy hendrerazellus portusce.</p>
              </div>
            </div>
            <div class="health-benefit-item">
              <span class="health-benefit-number">6</span>
              <div class="health-benefit-content">
                <strong>Improves Your Heart Health</strong>
                <p>Praesent vestibulum molestie lacus.<br>Aenean nonummy hendrerazellus portusce.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Cultivation Modal -->
<div class="modal fade cultivation-modal" id="cultivationModal" tabindex="-1" aria-labelledby="cultivationModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title cultivation-title" id="cultivationModalLabel">Mushroom Box Kit Growing Instructions</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body cultivation-section pt-0">
        <div class="cultivation-subtitle">
          View this comprehensive guide on how to grow some of the most popular mushrooms using any of our Mushroom Box Kits
        </div>
        <div class="cultivation-list">
          <div class="cultivation-left">
            <div class="cultivation-step-item">
              <span class="cultivation-step-number">1</span>
              <div class="cultivation-step-content">
                <strong>Step 1: Cut the bag</strong>
                <p>Praesent vestibulum molestie lacus.<br>Aenean nonummy hendrerasellus portusce.</p>
              </div>
            </div>
            <div class="cultivation-step-item">
              <span class="cultivation-step-number">3</span>
              <div class="cultivation-step-content">
                <strong>Step 3: Cover the kit with the humidity tent</strong>
                <p>Praesent vestibulum molestie lacus.<br>Aenean nonummy hendrerasellus portusce.</p>
              </div>
            </div>
            <div class="cultivation-step-item">
              <span class="cultivation-step-number">5</span>
              <div class="cultivation-step-content">
                <strong>Step 5: Watch your mushrooms grow!</strong>
                <p>Praesent vestibulum molestie lacus.<br>Aenean.</p>
              </div>
            </div>
          </div>
          <div class="cultivation-center">
            <img src="assets/images/mushroom-cultivation.jpg" alt="Mushroom Box Kit" />
          </div>
          <div class="cultivation-right">
            <div class="cultivation-step-item">
              <span class="cultivation-step-number">2</span>
              <div class="cultivation-step-content">
                <strong>Step 2: Place the kit in the ideal location</strong>
                <p>Praesent vestibulum molestie lacus.<br>Aenean.</p>
              </div>
            </div>
            <div class="cultivation-step-item">
              <span class="cultivation-step-number">4</span>
              <div class="cultivation-step-content">
                <strong>Step 4: Mist</strong>
                <p>Praesent vestibulum molestie lacus.<br>Aenean nonummy hendrerasellus portusce.</p>
              </div>
            </div>
            <div class="cultivation-step-item">
              <span class="cultivation-step-number">6</span>
              <div class="cultivation-step-content">
                <strong>Step 6: Harvest, eat, and enjoy!</strong>
                <p>Praesent vestibulum molestie lacus.<br>Aenean nonummy hendrerazellus portusce.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- FAQ Section -->
<section class="section-padding faq-bg-section">
    <div class="faq-bg-overlay"></div>
    <div class="container faq-bg-content">
        <div class="text-center mb-5 fade-in">
            <h2 class="accent-font">Frequently Asked Questions</h2>
            <p class="lead">Get answers to common questions about mushrooms</p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion fade-in" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                How long do fresh mushrooms last?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Fresh mushrooms typically last 5-7 days when stored properly in the refrigerator. Store them in a paper bag or breathable container to maintain optimal freshness. Avoid plastic bags as they trap moisture and cause mushrooms to spoil faster.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Are your mushrooms really organic?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, all our mushrooms are certified organic. We use only organic substrates and follow strict organic farming practices. Our products are regularly tested and certified by recognized organic certification bodies to ensure compliance with organic standards.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Can I grow mushrooms at home?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Absolutely! We offer complete growing kits that make home cultivation easy and enjoyable. Our kits include everything you need: substrate, spawn, and detailed instructions. Most varieties can be grown indoors with minimal space and equipment.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                What's the nutritional value of mushrooms?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Mushrooms are low in calories but rich in protein, fiber, vitamins (especially B vitamins and vitamin D), and minerals like selenium and potassium. They're also a good source of antioxidants and have immune-boosting properties. Different varieties offer varying nutritional profiles.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                Do you offer delivery services?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, we offer same-day delivery within Kandy and surrounding areas. For other regions, we provide next-day delivery with proper cold chain maintenance to ensure freshness. Delivery charges vary based on location and order value.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recipe Modals -->
<div class="modal fade" id="recipe1Modal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Oyster Mushroom Stir Fry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <img src="assets/images/stirfry.jpg" alt="Mushroom Stir Fry" class="img-fluid rounded mb-3">
                <div class="recipe-meta mb-3">
                    <span><i class="fas fa-clock"></i> 15 mins</span>
                    <span><i class="fas fa-users"></i> 4 servings</span>
                    <span><i class="fas fa-fire"></i> Easy</span>
                </div>
                <h6>Ingredients:</h6>
                <ul>
                    <li>250g fresh oyster mushrooms, sliced</li>
                    <li>1 bell pepper, sliced</li>
                    <li>1 onion, sliced</li>
                    <li>2 cloves garlic, minced</li>
                    <li>2 tbsp soy sauce</li>
                    <li>1 tbsp sesame oil</li>
                    <li>1 tsp ginger, grated</li>
                    <li>Salt and pepper to taste</li>
                    <li>Green onions for garnish</li>
                </ul>
                <h6>Instructions:</h6>
                <ol>
                    <li>Heat sesame oil in a large pan over high heat.</li>
                    <li>Add garlic and ginger, stir-fry for 30 seconds.</li>
                    <li>Add mushrooms and cook for 3-4 minutes until golden.</li>
                    <li>Add bell pepper and onion, stir-fry for 2-3 minutes.</li>
                    <li>Add soy sauce, salt, and pepper. Toss well.</li>
                    <li>Garnish with green onions and serve hot.</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>