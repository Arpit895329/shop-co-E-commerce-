<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title(); ?></title>
    <link href="https://api.fontshare.com/v2/css?f[]=integral-cf@800,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Satoshi:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<?php 
$announcement_text = get_field('announcement_text', 'option') ?: 'Sign up and get 20% off to your first order.';
?>
<div class="announcement-bar">
    <p>
        <?php echo $announcement_text; ?> 
        <a href="#" class="underline-link">Sign Up Now</a>
    </p>
    <span class="close-icon">×</span>
</div>

<header class="site-header">
    <div class="nav-left">
        <button class="hamburger-menu">☰</button>
        <div class="logo">SHOP.CO</div>
    </div>
    
    <div class="nav-icons">
        <span class="icon search-icon">🔍</span>
        <span class="icon cart-icon">🛒</span>
        <span class="icon user-icon">👤</span>
    </div>
</header>