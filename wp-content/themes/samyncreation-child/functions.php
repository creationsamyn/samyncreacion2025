<?php
// Salir si se accede directamente
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * CSS + JS (versionados) y Google Fonts
 */
add_action('wp_enqueue_scripts', function () {
  // CSS padre
  wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css', [], null);

  // CSS hijo (versionado por mtime)
  $css_rel = '/css/themes.css';
  $css_uri = get_stylesheet_directory_uri() . $css_rel;
  $css_abs = get_stylesheet_directory()    . $css_rel;
  wp_enqueue_style('theme-style', $css_uri, ['parent-style'], file_exists($css_abs) ? filemtime($css_abs) : null);

  // Google Fonts (display=swap)
  wp_enqueue_style(
    'samyn-fonts',
    'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap',
    [],
    null
  );

  // JS del tema (en footer + versionados)
  $js_dir = get_stylesheet_directory()    . '/js';
  $js_uri = get_stylesheet_directory_uri() . '/js';

  wp_enqueue_script('menu-toggle', $js_uri . '/main.js',   [], file_exists($js_dir.'/main.js')   ? filemtime($js_dir.'/main.js')   : null, true);
  wp_enqueue_script('scripts',     $js_uri . '/script.js', [], file_exists($js_dir.'/script.js') ? filemtime($js_dir.'/script.js') : null, true);
  wp_enqueue_script('galery',      $js_uri . '/galery.js', [], file_exists($js_dir.'/galery.js') ? filemtime($js_dir.'/galery.js') : null, true);

  // Lazy videos
  wp_enqueue_script(
    'lazy-videos',
    $js_uri . '/lazy-videos.js',
    [],
    file_exists($js_dir.'/lazy-videos.js') ? filemtime($js_dir.'/lazy-videos.js') : null,
    true
  );
}, 20);

/**
 * Marcar scripts con strategy=defer (WP 6.3+)
 */
add_action('wp_enqueue_scripts', function () {
  foreach (['menu-toggle','scripts','galery','lazy-videos'] as $h) {
    if (wp_script_is($h, 'enqueued') || wp_script_is($h, 'registered')) {
      wp_script_add_data($h, 'strategy', 'defer');
    }
  }
}, 40);

/**
 * (Opcional) Font Awesome – quítalo si no lo usas
 */
add_action('wp_enqueue_scripts', function () {
  wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css', [], null);
}, 30);

/**
 * Registrar menú(s)
 */
add_action('after_setup_theme', function () {
  register_nav_menus([
    'main-menu' => __('Menu principal', 'samyncreacion-child'),
  ]);
});

/**
 * Resource Hints para Google Fonts (preconnect/dns-prefetch)
 */
add_filter('wp_resource_hints', function($hints, $relation){
  if ($relation === 'preconnect' || $relation === 'dns-prefetch') {
    $hints[] = 'https://fonts.googleapis.com';
    $hints[] = 'https://fonts.gstatic.com';
  }
  return array_unique($hints);
}, 10, 2);

/**
 * Preload del HÉROE (bgr-1.webp) solo en Home
 */
add_action('wp_head', function () {
  if ( ! is_front_page() ) return;

  $bg_rel = '/img/bgr-1.webp';
  $bg_abs = get_stylesheet_directory() . $bg_rel;
  $bg_uri = get_stylesheet_directory_uri() . $bg_rel;

  if ( file_exists($bg_abs) ) {
    echo '<link rel="preload" as="image" href="' . esc_url($bg_uri) . '" fetchpriority="high" type="image/webp" imagesizes="100vw">' . "\n";
  }
}, 6);

/**
 * (Opcional) Quitar jQuery Migrate en el front
 */
add_action('wp_default_scripts', function( $scripts ){
  if ( is_admin() || wp_doing_ajax() ) return;
  if ( isset( $scripts->registered['jquery'] ) ) {
    $scripts->registered['jquery']->deps = array_diff(
      $scripts->registered['jquery']->deps,
      ['jquery-migrate']
    );
  }
});

/**
 * (Opcional) Desactivar Emojis
 */
add_action('init', function () {
  remove_action('wp_head', 'print_emoji_detection_script', 7);
  remove_action('wp_print_styles', 'print_emoji_styles');
  remove_action('admin_print_scripts', 'print_emoji_detection_script');
  remove_action('admin_print_styles', 'print_emoji_styles');
  add_filter('emoji_svg_url', '__return_false');
});
