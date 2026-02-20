<?php get_header(); ?>

<div class="container category-page-wrapper">
    <nav class="shop-breadcrumbs">
        Home > Casual
    </nav>

    <div class="category-layout">
        <aside class="filter-sidebar">
            <div class="filter-header">
                <h3>Filters</h3>
                <span class="icon">icon</span>
            </div>
            
            <div class="filter-section">
                <ul>
                    <li>T-shirts <span>></span></li>
                    <li>Shorts <span>></span></li>
                    <li>Shirts <span>></span></li>
                    <li>Hoodie <span>></span></li>
                    <li>Jeans <span>></span></li>
                </ul>
            </div>

            <div class="filter-section">
                <h4>Price</h4>
                <input type="range" min="50" max="200" value="100">
                <div class="price-labels"><span>$50</span><span>$200</span></div>
            </div>

            <div class="filter-section">
                <h4>Colors</h4>
                <div class="color-grid">
                    <span class="color-dot" style="background:#00C12B"></span>
                    <span class="color-dot" style="background:#F50606"></span>
                    <span class="color-dot" style="background:#F5DD06"></span>
                    <span class="color-dot" style="background:#F57906"></span>
                    <span class="color-dot active" style="background:#06CAF5"></span>
                </div>
            </div>

            <button class="apply-filter-btn">Apply Filter</button>
        </aside>

        <main class="product-content-area">
            <div class="content-header">
                <h2>Casual</h2>
                <div class="sort-box">
                    Showing 1-10 of 100 Products Sort by: <strong>Most Popular</strong>
                </div>
            </div>

            <div class="product-grid">
                <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                    <div class="product-card">
                        <div class="product-img-box">
                            <a href="<?php the_permalink(); ?>"><?php echo woocommerce_get_product_thumbnail(); ?></a>
                        </div>
                        <h3 class="product-title"><?php the_title(); ?></h3>
                        <div class="rating-stars">★★★★★ <span class="rating-num">4.5/5</span></div>
                        <div class="product-price"><?php global $product; echo $product->get_price_html(); ?></div>
                    </div>
                <?php endwhile; endif; ?>
            </div>
        </main>
    </div>
</div>

<?php get_footer(); ?>