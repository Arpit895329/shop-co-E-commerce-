<?php get_header(); ?>

<main class="homepage-container">

    <section class="hero-section">
        <h1 class="hero-title">
            <?php the_field('hero_headline'); ?>
        </h1>

        <p class="hero-subtext">
            <?php the_field('hero_subheadline'); ?>
        </p>

        <a href="#" class="shop-now-btn">
            <?php the_field('hero_btn_text'); ?>
        </a>

        <div class="stats-container">
            <div class="stat-box">
                <span class="stat-num">200+</span>
                <span class="stat-label">International Brands</span>
            </div>
            <div class="stat-box">
                <span class="stat-num">2,000+</span>
                <span class="stat-label">High-Quality Products</span>
            </div>
            <div class="stat-box">
                <span class="stat-num">30,000+</span>
                <span class="stat-label">Happy Customers</span>
            </div>
        </div>

        <div class="hero-image-wrapper">
            <img src="https://upload.wikimedia.org/wikipedia/commons/2/29/Black_star_popup.svg" class="star-small floating">
            
            <?php 
            $hero_img = get_field('hero_image'); 
            if($hero_img): ?>
                <img src="<?php echo $hero_img; ?>" alt="Model" class="main-hero-img">
            <?php endif; ?>

            <img src="https://upload.wikimedia.org/wikipedia/commons/2/29/Black_star_popup.svg" class="star-big floating">
        </div>
    </section>

    <section class="brands-strip">
        <div class="brand-item">VERSACE</div>
        <div class="brand-item">ZARA</div>
        <div class="brand-item">GUCCI</div>
        <div class="brand-item">PRADA</div>
        <div class="brand-item">Calvin Klein</div>
    </section>

</main>

<?php get_footer(); ?>