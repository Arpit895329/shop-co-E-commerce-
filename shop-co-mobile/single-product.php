<?php get_header(); ?>

<div class="container product-detail-main">
    <nav class="shop-breadcrumbs">
        Home > Shop > Men > T-shirts
    </nav>

    <?php while ( have_posts() ) : the_post(); global $product; ?>
        <div class="product-layout-grid">
            
            <div class="product-gallery-container">
                <div class="vertical-thumbnails">
                    <?php 
                    $attachment_ids = $product->get_gallery_image_ids();
                    if ( $attachment_ids ) {
                        foreach ( $attachment_ids as $id ) {
                            echo '<div class="thumb-box">' . wp_get_attachment_image($id, 'thumbnail') . '</div>';
                        }
                    }
                    ?>
                </div>
                <div class="main-display-image">
                    <?php echo get_the_post_thumbnail($post->ID, 'full'); ?>
                </div>
            </div>

            <div class="product-details-container">
                <h1 class="product-entry-title"><?php the_title(); ?></h1>
                
                <div class="rating-line">
                    <span class="stars">★★★★★</span>
                    <span class="rating-text">4.5/5</span>
                </div>

                <div class="price-line">
                    <span class="current-price">$<?php echo $product->get_price(); ?></span>
                    <span class="old-price">$300</span>
                    <span class="discount-tag">-40%</span>
                </div>

                <p class="product-description">
                    This graphic t-shirt which is perfect for any occasion. Crafted from a soft and breathable fabric, it offers superior comfort and style.
                </p>

                <hr class="divider-line">

                <div class="selection-group">
                    <p class="selection-label">Select Colors</p>
                    <div class="color-options-flex">
                        <span class="color-circle active" style="background:#4F4631"></span>
                        <span class="color-circle" style="background:#314F4A"></span>
                        <span class="color-circle" style="background:#31344F"></span>
                    </div>
                </div>

                <hr class="divider-line">

                <div class="selection-group">
                    <p class="selection-label">Choose Size</p>
                    <div class="size-options-flex">
                        <span class="size-pill">Small</span>
                        <span class="size-pill">Medium</span>
                        <span class="size-pill active">Large</span>
                        <span class="size-pill">X-Large</span>
                    </div>
                </div>

                <hr class="divider-line">

                <div class="cart-interaction-row">
                    <div class="qty-selector">
                        <button type="button">-</button>
                        <span>1</span>
                        <button type="button">+</button>
                    </div>
                    <button class="add-to-cart-action">Add to Cart</button>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>
<div class="product-tabs-wrapper">
    <?php woocommerce_output_product_data_tabs(); ?>
</div>
<section id="reviews" class="woocommerce-Reviews">
    <?php 
    if ( comments_open() ) {
        comments_template(); 
    }
    ?>
</section>
<section class="related-products-section">
    <div class="container">
        <h2 class="section-title">YOU MIGHT ALSO LIKE</h2>
        <div class="product-grid">
            <?php
            $args = array(
                'post_type' => 'product',
                'posts_per_page' => 4,
                'orderby' => 'rand', // Shows random products
                'post__not_in' => array( get_the_ID() ) // Don't show the current product
            );
            $loop = new WP_Query( $args );
            if ( $loop->have_posts() ) :
                while ( $loop->have_posts() ) : $loop->the_post(); ?>
                    <div class="product-card">
                        <div class="product-img-box">
                            <a href="<?php the_permalink(); ?>">
                                <?php echo woocommerce_get_product_thumbnail(); ?>
                            </a>
                        </div>
                        <h3 class="product-title"><?php the_title(); ?></h3>
                        <div class="rating-stars">★★★★★ <span class="rating-num">4.5/5</span></div>
                        <div class="product-price">
                            <?php global $product; echo $product->get_price_html(); ?>
                        </div>
                    </div>
                <?php endwhile;
            endif;
            wp_reset_postdata();
            ?>
        </div>
    </div>
</section>
<div class="product-selection-form">
    <?php woocommerce_template_single_add_to_cart(); ?>
</div>
<?php get_footer(); ?>