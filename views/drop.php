<?php 
$pageCss = ['style', 'product'];
ob_start(); 
?>
    <div class="container" style="padding: 20px 15px;">
        <!-- Top Carousel Slide -->
        <div class="carousel-slide">
            <h2>Slides</h2>
        </div>

        <!-- Category Filters -->
        <div class="category-filter">
            <button class="category-btn active" onclick="filterCategory(this, 'all')">All</button>
            <button class="category-btn" onclick="filterCategory(this, 'women')">Women</button>
            <button class="category-btn" onclick="filterCategory(this, 'men')">Men</button>
            <button class="category-btn" onclick="filterCategory(this, 'kids')">Kids</button>
        </div>

        <!-- New Drop Product Section -->
        <section class="product-section">
            <div class="container">
                <div class="row g-4">
                    <?php if (!empty($newDropProducts)): ?>
                        <?php foreach ($newDropProducts as $product): ?>
                            <div class="col-lg-3 col-md-6 col-sm-6">
                                <?php include BASE_PATH . '/views/components/product-card.php'; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="alert alert-info text-center">
                                <i class="bi bi-info-circle"></i> No new products available at the moment. Check back soon!
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- Middle Carousel Slide -->
        <div class="carousel-slide">
            <h2>Slides</h2>
        </div>

        <!-- Trending Now Section -->
        <div class="section-header">
            <span class="section-label">TRENDING NOW</span>
            <button class="explore-btn" onclick="exploreMore()">
                Explore
                <i class="bi bi-arrow-right"></i>
            </button>
        </div>

        <!-- Trending Product Section -->
        <section class="product-section">
            <div class="container">
                <div class="row g-4">
                    <?php if (!empty($trendingProducts)): ?>
                        <?php foreach ($trendingProducts as $product): ?>
                            <div class="col-lg-3 col-md-6 col-6">
                                <?php include BASE_PATH . '/views/components/product-card.php'; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="alert alert-info text-center">
                                <i class="bi bi-info-circle"></i> No trending products available at the moment. Check back soon!
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
       
    </div>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>