<?php
if (!defined('ABSPATH')) exit;

function smti_breadcrumbs(){
  if(is_front_page()) return;
  echo '<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="'.esc_url(home_url('/')).'">Beranda</a><span>›</span>';
  if(is_singular()) echo '<span>'.esc_html(get_the_title()).'</span>';
  elseif(is_archive()) echo '<span>'.esc_html(wp_strip_all_tags(get_the_archive_title())).'</span>';
  elseif(is_search()) echo '<span>Hasil Pencarian</span>';
  else echo '<span>Halaman</span>';
  echo '</nav>';
}
