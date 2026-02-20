<?php get_header(); ?>

<div class="container category-page-wrapper">
    <nav class="shop-breadcrumbs">Home > Casual</nav>

    <div class="category-main-flex">
        
        <aside class="filter-sidebar">
            <div class="filter-card">
                <div class="filter-header">
                    <h3>Filters</h3>
                    <span class="icon">⚙️</span>
                </div>

                <div class="filter-section">
                    <ul class="filter-category-list">
                        <li>T-shirts <span class="chevron">></span></li>
                        <li>Shorts <span class="chevron">></span></li>
                        <li>Shirts <span class="chevron">></span></li>
                        <li>Hoodie <span class="chevron">></span></li>
                        <li>Jeans <span class="chevron">></span></li>
                    </ul>
                </div>

                <div class="filter-section">
                    <div class="filter-title-row">
                        <h4>Price</h4>
                        <span class="toggle-icon">^</span>
                    </div>
                    <div class="price-slider-ui">
                        <div class="slider-track"></div>
                        <div class="slider-handles">
                            <span class="handle min"></span>
                            <span class="handle max"></span>
                        </div>
                        <div class="slider-labels"><span>$50</span><span>$200</span></div>
                    </div>
                </div>

                <div class="filter-section">
                    <div class="filter-title-row">
                        <h4>Colors</h4>
                        <span class="toggle-icon">^</span>
                    </div>
                    <div class="color-swatches">
                        <span class="swatch" style="background:#00C12B"></span>
                        <span class="swatch" style="background:#F50606"></span>
                        <span class="swatch" style="background:#F5DD06"></span>
                        <span class="swatch" style="background:#F57906"></span>
                        <span class="swatch" style="background:#06CAF5"></span>
                        <span class="swatch active" style="background:#0000FF"></span>
                        <span class="swatch" style="background:#8000FF"></span>
                        <span class="swatch" style="background:#FF007F"></span>
                        <span class="swatch" style="background:#FFFFFF; border: 1px solid #eee;"></span>
                        <span class="swatch" style="background:#000000"></span>
                    </div>
                </div>

                <div class="filter-section">
                    <div class="filter-title-row">
                        <h4>Size</h4>
                        <span class="toggle-icon">^</span>
                    </div>
                    <div class="size-chips-grid">
                        <span class="chip">XX-Small</span>
                        <span class="chip">X-Small</span>
                        <span class="chip">Small</span>
                        <span class="chip">Medium</span>
                        <span class="chip active">Large</span>
                        <span class="chip">X-Large</span>
                        <span class="chip">XX-Large</span>
                        <span class="chip">3X-Large</span>
                        <span class="chip">4X-Large</span>
                    </div>
                </div>

                <div class="filter-section">
                    <div class="filter-title-row">
                        <h4>Dress Style</h4>
                        <span class="toggle-icon">^</span>
                    </div>
                    <ul class="filter-category-list">
                        <li>Casual <span class="chevron">></span></li>
                        <li>Formal <span class="chevron">></span></li>
                        <li>Party <span class="chevron">></span></li>
                        <li>Gym <span class="chevron">></span></li>
                    </ul>
                </div>

                <button class="apply-filter-btn">Apply Filter</button>
            </div>
        </aside>

        <main class="product-content">
            <div class="content-header">
                <h2>Casual</h2>
                <div class="sort-meta">
                    Showing 1-10 of 100 Products Sort by: 
                    <select class="sort-dropdown">
                        <option>Most Popular</option>
                        <option>Newest</option>
                        <option>Price: Low to High</option>
                    </select>
                </div>
            </div>

            <div class="product-grid">
                <?php
                if ( have_posts() ) :
                    while ( have_posts() ) : the_post(); 
                        global $product; ?>
                        
                        <div class="product-card">
                            <a href="<?php the_permalink(); ?>">
                                <div class="product-img-box">
                                    <?php 
                                    if ( has_post_thumbnail() ) {
                                        the_post_thumbnail('medium'); 
                                    } else {
                                        echo '<img src="' . wc_placeholder_img_src() . '" alt="Placeholder">';
                                    }
                                    ?>
                                    <?php if ( $product->is_on_sale() ) : ?>
                                        <span class="discount-badge">-<?php echo round( ( ( $product->get_regular_price() - $product->get_sale_price() ) / $product->get_regular_price() ) * 100 ); ?>%</span>
                                    <?php endif; ?>
                                </div>
                                
                                <h3 class="product-title"><?php the_title(); ?></h3>
                                
                                <div class="rating-stars">
                                    <?php echo wc_get_rating_html( $product->get_average_rating() ); ?>
                                    <span class="rating-num"><?php echo $product->get_average_rating(); ?>/5</span>
                                </div>

                                <div class="product-price">
                                    <?php echo $product->get_price_html(); ?>
                                </div>
                            </a>

                            <div class="add-to-cart-wrapper">
                                <?php woocommerce_template_loop_add_to_cart(); ?>
                            </div>
                        </div>

                    <?php endwhile;
                else : ?>
                    <p class="no-products">No products found in this category.</p>
                <?php endif; ?>
            </div>

            <div class="pagination-container">
                <button class="pag-btn prev"><span class="arrow">←</span> Previous</button>
                <div class="page-numbers">
                    <span class="active">1</span>
                    <span>2</span>
                    <span>3</span>
                    <span class="dots">...</span>
                    <span>8</span>
                    <span>9</span>
                    <span>10</span>
                </div>
                <button class="pag-btn next">Next <span class="arrow">→</span></button>
            </div>
        </main>
    </div>
</div>

<?php get_footer(); ?>