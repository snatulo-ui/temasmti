<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#primary"><?php esc_html_e('Lewati ke konten utama','smti-modern'); ?></a>
<div id="page" class="site">
  <?php if (get_theme_mod('srtema_show_topbar', true)) : ?>
  <div class="topbar">
    <div class="container topbar-inner">
      <span><?php echo esc_html(get_theme_mod('srtema_topbar_label', '◉ Kementerian Perindustrian RI')); ?></span>
      <div class="topbar-links">
        <span><?php echo esc_html(wp_date('l, d F Y')); ?></span>
        <a href="<?php echo esc_url(home_url('/kontak/')); ?>">Kontak</a>
        <a href="<?php echo esc_url(home_url('/ppid/')); ?>">PPID</a>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <?php
  $sticky_class = get_theme_mod('srtema_sticky_header', true) ? 'is-sticky' : '';
  $nav_layout   = get_theme_mod('srtema_nav_layout', 'classic');
  $cta_text     = get_theme_mod('srtema_header_cta_text', '');
  $cta_url      = get_theme_mod('srtema_header_cta_url', home_url('/ppdb/'));
  ?>
  <header class="site-header nav-<?php echo esc_attr($nav_layout); ?> <?php echo esc_attr($sticky_class); ?>">
    <div class="container nav-wrap">
      <a class="site-brand" href="<?php echo esc_url(home_url('/')); ?>">
        <?php
        if (has_custom_logo()) {
          the_custom_logo();
        } else {
          echo '<span class="brand-mark">✥</span>';
        }
        ?>
        <span class="brand-text">
          <strong><?php echo esc_html(get_theme_mod('smti_school_name', 'SMK SMTI')); ?></strong>
          <b><?php echo esc_html(get_theme_mod('smti_school_city', 'BANDA ACEH')); ?></b>
          <small><?php echo esc_html(get_theme_mod('smti_school_tagline', 'Sekolah Vokasi Industri Modern')); ?></small>
        </span>
      </a>

      <button class="menu-toggle" type="button" aria-controls="primary-navigation" aria-expanded="false" aria-label="<?php esc_attr_e('Buka menu','smti-modern'); ?>">
        <span aria-hidden="true">☰</span>
      </button>

      <nav id="primary-navigation" class="main-navigation" aria-label="<?php esc_attr_e('Menu Utama','smti-modern'); ?>">
        <?php
        wp_nav_menu(array(
          'theme_location' => 'primary',
          'menu_id' => 'primary-menu',
          'container' => false,
          'fallback_cb' => 'smti_menu_fallback',
        ));
        ?>
        <?php if (!empty($cta_text)) : ?>
          <a href="<?php echo esc_url($cta_url); ?>" class="btn btn-yellow header-cta-btn"><?php echo esc_html($cta_text); ?></a>
        <?php endif; ?>
        <?php if (get_theme_mod('srtema_show_search', true)) : ?>
          <button class="search-toggle" type="button" aria-controls="site-search-panel" aria-label="<?php esc_attr_e('Buka pencarian','smti-modern'); ?>" aria-expanded="false">⌕</button>
        <?php endif; ?>
      </nav>
    </div>
    <?php if (get_theme_mod('srtema_show_search', true)) : ?>
    <div id="site-search-panel" class="search-panel">
      <div class="container"><?php get_search_form(); ?></div>
    </div>
    <?php endif; ?>
  </header>
