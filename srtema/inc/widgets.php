<?php
if (!defined('ABSPATH')) exit;

function smti_widgets_init(){
  register_sidebar(array(
    'name'=>'Sidebar Utama','id'=>'sidebar-1','description'=>'Widget sidebar halaman berita.',
    'before_widget'=>'<section id="%1$s" class="widget %2$s card p-4 mb-4">',
    'after_widget'=>'</section>','before_title'=>'<h3 class="widget-title">','after_title'=>'</h3>',
  ));
  register_sidebar(array(
    'name'=>'Footer Widget','id'=>'footer-1','description'=>'Widget tambahan footer.',
    'before_widget'=>'<section id="%1$s" class="widget %2$s">','after_widget'=>'</section>',
    'before_title'=>'<h4 class="widget-title">','after_title'=>'</h4>',
  ));
}
add_action('widgets_init','smti_widgets_init');
