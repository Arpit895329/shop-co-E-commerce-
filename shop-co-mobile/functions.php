<?php
/**
 * Arpit Tiwari Theme Functions
 */

function arpit_tiwari_setup() {
    // 1. Enable WooCommerce support so product pages work correctly
    add_theme_support( 'woocommerce' );

    // 2. Enable Custom Logo support for your header/footer
    add_theme_support( 'custom-logo' );

    // 3. Enable Featured Images for products and posts
    add_theme_support( 'post-thumbnails' );

    // 4. Let WordPress manage the document title
    add_theme_support( 'title-tag' );
}
add_action( 'after_setup_theme', 'arpit_tiwari_setup' );

/**
 * Enqueue scripts and styles
 */
function arpit_tiwari_scripts() {
    // Load your main style.css file
    wp_enqueue_style( 'main-style', get_stylesheet_uri() );
}
add_action( 'wp_enqueue_scripts', 'arpit_tiwari_scripts' );
/**
 * Customize WooCommerce Product Tabs
 */
add_filter( 'woocommerce_product_tabs', 'custom_product_tabs_refinement', 98 );
function custom_product_tabs_refinement( $tabs ) {
    // 1. Rename "Description" to "Product Details"
    if ( isset( $tabs['description'] ) ) {
        $tabs['description']['title'] = __( 'Product Details', 'woocommerce' );
        $tabs['description']['priority'] = 10;
    }

    // 2. Ensure "Rating & Reviews" is high priority
    if ( isset( $tabs['reviews'] ) ) {
        $tabs['reviews']['title'] = __( 'Rating & Reviews', 'woocommerce' );
        $tabs['reviews']['priority'] = 20;
    }

    // 3. Add Custom FAQ Tab
    $tabs['faq_tab'] = array(
        'title'    => __( 'FAQs', 'woocommerce' ),
        'priority' => 30,
        'callback' => 'custom_faq_tab_content'
    );

    return $tabs;
}

// Content for the FAQ Tab
function custom_faq_tab_content() {
    echo '<h2>Frequently Asked Questions</h2>';
    echo '<p>Add your product-specific FAQs here or pull them from custom fields.</p>';
}
add_filter( 'woocommerce_product_tabs', 'refine_tabs_for_figma', 98 );
function refine_tabs_for_figma( $tabs ) {
    // 1. Rename "Description" to "Product Details"
    if ( isset( $tabs['description'] ) ) {
        $tabs['description']['title'] = __( 'Product Details' );
    }

    // 2. Add Custom FAQ Tab
    $tabs['faq_tab'] = array(
        'title'    => __( 'FAQs' ),
        'priority' => 30,
        'callback' => 'display_custom_faq_content'
    );
    return $tabs;
}

function display_custom_faq_content() {
    echo '<h2>Frequently Asked Questions</h2>';
    echo '<p>Add your FAQ data here or use ACF fields to make it dynamic.</p>';
}
add_filter( 'woocommerce_product_tabs', 'refine_product_page_tabs', 98 );
function refine_product_page_tabs( $tabs ) {
    // 1. Rename Description
    if ( isset( $tabs['description'] ) ) {
        $tabs['description']['title'] = __( 'Product Details' );
    }

    // 2. Add Custom FAQ
    $tabs['faq_tab'] = array(
        'title'    => __( 'FAQs' ),
        'priority' => 30,
        'callback' => 'display_faq_content'
    );

    return $tabs;
}

function display_faq_content() {
    echo '<h2>Frequently Asked Questions</h2>';
    echo '<p>Add your product FAQ content here.</p>';
}
// Force redirect to the Cart page after clicking 'Add to Cart'
add_filter( 'woocommerce_add_to_cart_redirect', 'custom_add_to_cart_redirect' );
function custom_add_to_cart_redirect() {
    return wc_get_cart_url(); // Automatically uses the ID 36 page you set
}