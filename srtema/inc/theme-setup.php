<?php
if (!defined('ABSPATH')) exit;

function smti_setup() {
  load_theme_textdomain('smti-modern', SMTI_DIR . '/languages');
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('custom-logo', array('height'=>70,'width'=>220,'flex-height'=>true,'flex-width'=>true));
  add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
  add_theme_support('custom-background', array('default-color'=>'ffffff'));
  add_theme_support('automatic-feed-links');
  add_image_size('smti-card', 700, 420, true);
  add_image_size('smti-thumb', 500, 300, true);

  register_nav_menus(array(
    'primary' => __('Menu Utama','smti-modern'),
    'footer' => __('Menu Footer','smti-modern'),
  ));
}
add_action('after_setup_theme','smti_setup');

function smti_menu_fallback() {
  echo '<ul id="primary-menu">';
  $items = array(
    'Beranda'=>home_url('/'),'Profil'=>home_url('/profil/'),'Kompetensi Keahlian'=>home_url('/kompetensi-keahlian/'),
    'Layanan'=>home_url('/layanan/'),'Berita'=>home_url('/berita/'),'Agenda'=>home_url('/agenda/'),
    'Galeri'=>home_url('/galeri/'),'PPDB'=>home_url('/ppdb/')
  );
  foreach($items as $label=>$url) echo '<li><a href="'.esc_url($url).'">'.esc_html($label).'</a></li>';
  echo '</ul>';
}
