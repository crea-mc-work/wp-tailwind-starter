<?php
// Soportes básicos + location del menú
add_action('after_setup_theme', function () {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');

  register_nav_menus([
    'primary' => __('Menú principal', 'psi-theme'),
  ]);
});

// Encolar Tailwind compilado y el JS del hamburguesa
add_action('wp_enqueue_scripts', function () {
  // CSS
  $css_rel  = '/dist/style.css';
  $css_path = get_stylesheet_directory() . $css_rel;
  $css_ver  = file_exists($css_path) ? filemtime($css_path) : wp_get_theme()->get('Version');
  if (file_exists($css_path)) {
    wp_enqueue_style('psi-style', get_stylesheet_directory_uri() . $css_rel, [], $css_ver);
  }

  // JS
  $js_rel  = '/assets/js/nav.js';
  $js_path = get_stylesheet_directory() . $js_rel;
  $js_ver  = file_exists($js_path) ? filemtime($js_path) : wp_get_theme()->get('Version');
  if (file_exists($js_path)) {
    wp_enqueue_script('psi-nav', get_stylesheet_directory_uri() . $js_rel, [], $js_ver, true);
  }
});

// (Opcional) clases Tailwind en <a> del menú y resaltar el activo
add_filter('nav_menu_link_attributes', function ($atts, $item, $args) {
  if (($args->theme_location ?? '') === 'primary') {
    $cls = 'text-gray-800 hover:text-blue-600 transition-colors';
    if (in_array('current-menu-item', $item->classes ?? [], true)) {
      $cls .= ' text-blue-600 font-semibold';
    }
    $atts['class'] = trim(($atts['class'] ?? '') . ' ' . $cls);
  }
  return $atts;
}, 10, 3);

