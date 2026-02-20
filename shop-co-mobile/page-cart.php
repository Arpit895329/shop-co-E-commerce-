<?php get_header(); ?>

<div class="container cart-page-wrapper">
    <nav class="shop-breadcrumbs">Home > Cart</nav>
    <h1 class="page-title">YOUR CART</h1>

    <div class="cart-flex-container">
        <div class="cart-items-list">
            <?php if ( ! WC()->cart->is_empty() ) : ?>
                <div class="cart-items-outer-card">
                    <?php
                    foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) :
                        $_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
                        $product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

                        if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 ) :
                            $product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
                            ?>
                            
                            <div class="cart-product-row">
                                <div class="cart-prod-img">
                                    <?php echo $_product->get_image('thumbnail'); ?>
                                </div>
                                <div class="cart-prod-info">
                                    <div class="prod-header">
                                        <h3 class="prod-name"><?php echo esc_html( $_product->get_name() ); ?></h3>
                                        <?php
                                            echo apply_filters( 'woocommerce_cart_item_remove_link', sprintf(
                                                '<a href="%s" class="remove-item-btn" aria-label="%s" data-product_id="%s" data-cart_item_key="%s" data-product_sku="%s">🗑️</a>',
                                                esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
                                                esc_html__( 'Remove this item', 'woocommerce' ),
                                                esc_attr( $product_id ),
                                                esc_attr( $cart_item_key ),
                                                esc_attr( $_product->get_sku() )
                                            ), $cart_item_key );
                                        ?>
                                    </div>
                                    
                                    <div class="prod-meta-data">
                                        <?php echo wc_get_formatted_cart_item_data( $cart_item ); ?>
                                    </div>

                                    <div class="prod-footer">
                                        <span class="prod-price"><?php echo WC()->cart->get_product_price( $_product ); ?></span>
                                        <div class="qty-control-wrapper">
                                            <div class="quantity">
                                                <button type="button" class="minus">-</button>
                                                <input type="number" step="1" min="0" name="cart[<?php echo $cart_item_key; ?>][qty]" value="<?php echo $cart_item['quantity']; ?>" title="Qty" class="input-text qty text" size="4">
                                                <button type="button" class="plus">+</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php endif;
                    endforeach; ?>
                </div>
            <?php else : ?>
                <div class="empty-cart-msg">
                    <p>Your cart is currently empty.</p>
                    <a href="<?php echo wc_get_page_permalink( 'shop' ); ?>" class="checkout-btn">Return to Shop</a>
                </div>
            <?php endif; ?>
        </div>

       <aside class="order-summary-sidebar">
    <div class="summary-card">
        <h2 class="summary-title">Order Summary</h2>
        
        <div class="summary-details">
            <div class="summary-row">
                <span class="label">Subtotal</span>
                <span class="value"><?php echo WC()->cart->get_cart_subtotal(); ?></span>
            </div>
            
            <?php foreach ( WC()->cart->get_coupons() as $code => $coupon ) : ?>
                <div class="summary-row discount">
                    <span class="label">Discount (<?php echo esc_html( $code ); ?>)</span>
                    <span class="value">-<?php wc_cart_totals_coupon_html( $coupon ); ?></span>
                </div>
            <?php endforeach; ?>
            
            <div class="summary-row">
                <span class="label">Delivery Fee</span>
                <span class="value"><?php echo wc_price( WC()->cart->get_shipping_total() ); ?></span>
            </div>
        </div>

        <hr class="summary-divider">

        <div class="summary-row total">
            <span class="label">Total</span>
            <span class="value"><?php echo WC()->cart->get_total(); ?></span>
        </div>

        <form action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
            <div class="promo-container">
                <div class="promo-input-wrapper">
                    <span class="promo-icon">🏷️</span>
                    <input type="text" name="coupon_code" class="promo-input" id="coupon_code" value="" placeholder="Add promo code" />
                </div>
                <button type="submit" class="promo-apply-btn" name="apply_coupon" value="Apply coupon">Apply</button>
            </div>
        </form>

        <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="checkout-main-btn">
            Go to Checkout <span class="arrow">➔</span>
        </a>
    </div>
</aside>
    </div>
</div>

<?php get_footer(); ?>