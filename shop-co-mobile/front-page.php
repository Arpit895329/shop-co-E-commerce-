<?php get_header(); ?>

<section class="hero-section">
    <div class="container">
        <h1 class="hero-title"><?php the_field('hero_headline'); ?></h1>
        <p class="hero-subtext"><?php the_field('hero_subheadline'); ?></p>
        <a href="<?php the_field('hero_button_link'); ?>" class="shop-now-btn">
            <?php the_field('hero_button_text'); ?>
        </a>
        <div class="stats-container">
            <?php for ($i = 1; $i <= 3; $i++) : ?>
                <div class="stat-box">
                    <span class="stat-num"><?php the_field('stat_' . $i . '_num'); ?></span>
                    <span class="stat-label"><?php the_field('stat_' . $i . '_label'); ?></span>
                </div>
            <?php endfor; ?>
        </div>
        <div class="hero-image-wrapper">
            <span class="star-small">✦</span> <span class="star-big">✦</span>
            <img src="<?php the_field('hero_image'); ?>" alt="Fashion Model" class="main-hero-img">
        </div>
    </div>
</section>

<section class="brands-strip">
    <div class="brand-track">
        <?php if( have_rows('brand_logos') ): ?>
            <?php while( have_rows('brand_logos') ): the_row(); 
                $logo_url = get_sub_field('logo_image'); ?>
                <img src="<?php echo $logo_url; ?>" class="brand-logo">
            <?php endwhile; ?>
        <?php else: ?>
            <h2 style="color:white; opacity:0.6;">VERSACE</h2>
            <h2 style="color:white; opacity:0.6;">ZARA</h2>
            <h2 style="color:white; opacity:0.6;">GUCCI</h2>
            <h2 style="color:white; opacity:0.6;">PRADA</h2>
            <h2 style="color:white; opacity:0.6;">CALVIN KLEIN</h2>
        <?php endif; ?>
    </div>
</section>

<section class="new-arrivals">
    <div class="container">
        <h2 class="section-title">NEW ARRIVALS</h2>
        <div class="product-grid">
            <?php 
            $args = array(
                'post_type' => 'product', 
                'posts_per_page' => 4, // Shows 4 as per Figma
                'orderby' => 'date',
                'order' => 'DESC'
            );
            $loop = new WP_Query( $args );
            if ( $loop->have_posts() ) :
                while ( $loop->have_posts() ) : $loop->the_post(); global $product; ?>
                <div class="product-card">
                    <a href="<?php the_permalink(); ?>">
                        <div class="product-img-box"><?php echo woocommerce_get_product_thumbnail(); ?></div>
                        <h3 class="product-title"><?php the_title(); ?></h3>
                        <div class="rating-stars">★★★★☆ <span class="rating-num">4.5/5</span></div>
                        <div class="product-price"><?php echo $product->get_price_html(); ?></div>
                    </a>
                </div>
            <?php endwhile; wp_reset_postdata(); endif; ?>
        </div>
        <div class="view-all-container">
            <a href="<?php echo get_permalink( wc_get_page_id( 'shop' ) ); ?>" class="view-all-btn">View All</a>
        </div>
    </div>
</section>

<hr style="border: none; border-top: 1px solid #0000001a; margin: 0 16px;">

<section class="new-arrivals">
    <div class="container">
        <h2 class="section-title">TOP SELLING</h2>
        <div class="product-grid">
            <?php 
            $args = array(
                'post_type' => 'product', 
                'posts_per_page' => 4,
                'meta_key' => 'total_sales',
                'orderby' => 'meta_value_num',
            );
            $loop = new WP_Query( $args );
            if ( $loop->have_posts() ) :
                while ( $loop->have_posts() ) : $loop->the_post(); global $product; ?>
                <div class="product-card">
                    <a href="<?php the_permalink(); ?>">
                        <div class="product-img-box"><?php echo woocommerce_get_product_thumbnail(); ?></div>
                        <h3 class="product-title"><?php the_title(); ?></h3>
                        <div class="rating-stars">★★★★☆ <span class="rating-num">4.5/5</span></div>
                        <div class="product-price"><?php echo $product->get_price_html(); ?></div>
                    </a>
                </div>
            <?php endwhile; wp_reset_postdata(); endif; ?>
        </div>
        <div class="view-all-container">
            <a href="<?php echo get_permalink( wc_get_page_id( 'shop' ) ); ?>" class="view-all-btn">View All</a>
        </div>
    </div>
</section>

<section class="browse-style">
    <div class="container">
        <div class="style-outer-container">
            <h2 class="section-title">Browse By Dress Style</h2>
            <div class="style-grid">
                <?php 
                $styles = array('casual', 'formal', 'party', 'gym'); 
                foreach ( $styles as $slug ) :
                    $term = get_term_by('slug', $slug, 'product_cat');
                    if ( $term ) :
                        $image_url = get_field('style_image', 'product_cat_' . $term->term_id); 
                ?>
                    <a href="<?php echo esc_url(get_term_link($term)); ?>" class="style-card card-<?php echo $slug; ?>">
                        <h3 class="style-name"><?php echo esc_html($term->name); ?></h3>
                        <?php if ( $image_url ) : ?>
                            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($term->name); ?>">
                        <?php else : ?>
                            <div class="placeholder-box">Missing Image</div>
                        <?php endif; ?>
                    </a>
                <?php endif; endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="happy-customers">
    <div class="container">
        <h2 class="section-title" style="text-align: left;">OUR HAPPY CUSTOMERS</h2>
        <div class="reviews-slider">
            <?php for ($i = 1; $i <= 3; $i++) : 
                $name = get_field('rev_' . $i . '_name');
                $text = get_field('rev_' . $i . '_text');
                if ($name) : ?>
                    <div class="review-card">
                        <div class="stars">★★★★★</div>
                        <div class="customer-info">
                            <span class="customer-name"><?php echo esc_html($name); ?></span>
                            <span class="verified-check">✔</span>
                        </div>
                        <p class="review-content">"<?php echo esc_html($text); ?>"</p>
                    </div>
                <?php endif; 
            endfor; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>