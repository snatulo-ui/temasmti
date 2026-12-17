<?php
if (!defined('ABSPATH')) exit;

function smti_enqueue_assets() {
  $theme_dir = get_template_directory();
  $theme_uri = get_template_directory_uri();
  $ver = defined('SMTI_VERSION') ? SMTI_VERSION : '1.0.0';

  // Gunakan Bootstrap-compatible CSS lokal yang sudah disertakan dalam theme.
  wp_enqueue_style(
    'smti-bootstrap',
    $theme_uri . '/assets/css/bootstrap.min.css',
    array(),
    $ver
  );

  // CSS utama WordPress theme (wajib dimuat lebih dahulu untuk metadata/theme styles).
  wp_enqueue_style(
    'smti-root',
    get_stylesheet_uri(),
    array('smti-bootstrap'),
    $ver
  );

  // CSS komponen utama.
  if (file_exists($theme_dir . '/assets/css/style.css')) {
    wp_enqueue_style(
      'smti-style',
      $theme_uri . '/assets/css/style.css',
      array('smti-root'),
      $ver
    );
  }

  // Responsive harus bergantung pada style utama agar urutan CSS konsisten.
  if (file_exists($theme_dir . '/assets/css/responsive.css')) {
    wp_enqueue_style(
      'smti-responsive',
      $theme_uri . '/assets/css/responsive.css',
      array('smti-style'),
      $ver
    );
  }

  $theme_colors = array(
    '--smti-blue' => get_theme_mod('srtema_primary_color', '#0b4fa8'),
    '--smti-blue-2' => get_theme_mod('srtema_primary_color', '#0b4fa8'),
    '--smti-yellow' => get_theme_mod('srtema_secondary_color', '#f4b400'),
    '--smti-header-bg' => get_theme_mod('srtema_header_bg', '#ffffff'),
    '--smti-nav-color' => get_theme_mod('srtema_nav_text_color', '#172033'),
    '--smti-footer-bg' => get_theme_mod('srtema_footer_bg', '#0b2239'),
  );
  $theme_variables = array();
  foreach ($theme_colors as $variable => $color) {
    $color = sanitize_hex_color($color);
    if ($color) {
      $theme_variables[] = $variable . ':' . $color;
    }
  }
  if ($theme_variables) {
    wp_add_inline_style('smti-style', ':root{' . implode(';', $theme_variables) . '}');
  }

  wp_enqueue_style(
    'smti-google-fonts',
    'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap',
    array(),
    null
  );

  // Bootstrap 5 tidak membutuhkan jQuery.
  wp_enqueue_script(
    'smti-bootstrap-js',
    $theme_uri . '/assets/js/bootstrap.bundle.min.js',
    array(),
    $ver,
    true
  );

  if (file_exists($theme_dir . '/assets/js/main.js')) {
    wp_enqueue_script(
      'smti-main',
      $theme_uri . '/assets/js/main.js',
      array('smti-bootstrap-js'),
      $ver,
      true
    );
  }

  if (file_exists($theme_dir . '/assets/js/slider.js')) {
    wp_enqueue_script(
      'smti-slider',
      $theme_uri . '/assets/js/slider.js',
      array('smti-main'),
      $ver,
      true
    );
    wp_localize_script('smti-slider', 'smtiThemeData', array(
      'assetsUrl' => $theme_uri . '/assets'
    ));
  }
}
add_action('wp_enqueue_scripts', 'smti_enqueue_assets');
