<?php
if (!defined('ABSPATH')) exit;

function smti_excerpt_length($length){ return 22; }
add_filter('excerpt_length','smti_excerpt_length',999);

function smti_excerpt_more($more){ return '…'; }
add_filter('excerpt_more','smti_excerpt_more');

function smti_posted_on(){
  echo '<span>'.esc_html(get_the_date()).'</span>';
}
