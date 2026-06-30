<?php
/**
 * Catholic Marksman Theme Functions
 *
 * @package CatholicMarksman
 */

if (!defined('ABSPATH')) {
    exit;
}

function catholicmarksman_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    add_theme_support('customize-selective-refresh-widgets');
    
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'catholicmarksman'),
        'footer' => __('Footer Menu', 'catholicmarksman')
    ));
    
    global $content_width;
    if (!isset($content_width)) {
        $content_width = 1200;
    }
}
add_action('after_setup_theme', 'catholicmarksman_setup');

function catholicmarksman_scripts() {
    wp_enqueue_style('catholicmarksman-style', get_stylesheet_uri(), array(), '1.0.0');
    wp_enqueue_style('catholicmarksman-fonts', 'https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;900&family=Inter:wght@300;400;500;600;700&display=swap', array(), null);
    wp_enqueue_script('catholicmarksman-main', get_template_directory_uri() . '/js/main.js', array(), '1.0.0', true);
    
    wp_localize_script('catholicmarksman-main', 'catholicmarksman_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('catholicmarksman_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'catholicmarksman_scripts');

function catholicmarksman_body_classes($classes) {
    if (is_page()) {
        $classes[] = 'page-' . sanitize_html_class(get_post_field('post_name'));
    }
    return $classes;
}
add_filter('body_class', 'catholicmarksman_body_classes');

function catholicmarksman_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'catholicmarksman_excerpt_length', 999);

function catholicmarksman_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'catholicmarksman_excerpt_more');

add_filter('use_default_gallery_style', '__return_false');

function catholicmarksman_script_loader_tag($tag, $handle) {
    if ('catholicmarksman-main' === $handle) {
        return str_replace(' src', ' defer src', $tag);
    }
    return $tag;
}
add_filter('script_loader_tag', 'catholicmarksman_script_loader_tag', 10, 2);

function catholicmarksman_login_logo() {
    ?>
    <style type="text/css">
        #login h1 a {
            background-image: none;
            text-indent: 0;
            width: auto;
            height: auto;
            font-size: 24px;
            font-weight: 800;
            color: #8B4513;
            text-decoration: none;
            font-family: 'Cinzel', serif;
        }
        #login h1 a:before {
            content: "✠ Catholic Marksman";
        }
        body.login {
            background: #1a1a1a;
        }
        .login form {
            background: #2d2d2d;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .login label {
            color: #9a9a9a;
        }
        .login input[type="text"],
        .login input[type="password"] {
            background: #1a1a1a;
            border: 1px solid rgba(255,255,255,0.1);
            color: #fff;
        }
        .wp-core-ui .button-primary {
            background: linear-gradient(135deg, #8B4513 0%, #6B3410 100%);
            border: none;
        }
    </style>
    <?php
}
add_action('login_enqueue_scripts', 'catholicmarksman_login_logo');

function catholicmarksman_admin_footer() {
    echo '<span id="footer-thankyou">✠ Catholic Marksman</span>';
}
add_filter('admin_footer_text', 'catholicmarksman_admin_footer');

remove_action('wp_head', 'wp_generator');
add_filter('xmlrpc_enabled', '__return_false');

function catholicmarksman_security_headers() {
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}
add_action('send_headers', 'catholicmarksman_security_headers');
