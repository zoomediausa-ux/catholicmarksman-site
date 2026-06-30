<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <?php wp_head(); ?>
    
    <title><?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?></title>
    
    <meta name="description" content="Catholic Marksman: Defending faith, family, and freedom through responsible firearms training and Catholic teaching.">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <?php if (is_page_template('page-home.php')) : ?>
    <style>
        .navbar{position:fixed;top:0;left:0;right:0;z-index:1000;padding:1rem 0;background:rgba(26,26,26,.95);backdrop-filter:blur(20px);border-bottom:1px solid rgba(255,255,255,.05)}
        .nav-container{display:flex;align-items:center;justify-content:space-between}
        .logo{display:flex;align-items:center;gap:.5rem;font-family:'Cinzel',serif;font-size:1.25rem;font-weight:700;color:#fff}
        .hero{position:relative;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:8rem 0 4rem;background:#1a1a1a;overflow:hidden}
        .hero-content{position:relative;z-index:1;text-align:center;max-width:800px;padding:0 1.5rem}
        .hero-title{font-size:clamp(3rem,8vw,5rem);font-weight:900;line-height:1.1;color:#fff;margin-bottom:1.5rem}
    </style>
    <?php endif; ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Navigation -->
<nav class="navbar" id="navbar">
    <div class="container nav-container">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
            <span class="logo-cross">✠</span>
            <span class="logo-text">Catholic <span class="logo-accent">Marksman</span></span>
        </a>
        
        <?php
        wp_nav_menu(array(
            'theme_location' => 'primary',
            'container' => false,
            'menu_class' => 'nav-menu',
            'fallback_cb' => false,
            'items_wrap' => '<ul id="navMenu" class="%2$s">%3$s</ul>'
        ));
        ?>
        
        <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</nav>
