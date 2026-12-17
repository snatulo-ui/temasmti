<?php
/**
 * Template Name: Front Page
 * Description: Main homepage template for SMTI.
 */

get_header();
?>

<main id="primary" class="site-main">

  <?php if (get_theme_mod('srtema_show_sec_hero', true)) : ?>
  <div id="hero" class="hero-wrapper">
    <?php get_template_part('template-parts/hero'); ?>
  </div>
  <?php endif; ?>
  
  <?php if (get_theme_mod('srtema_show_sec_statistik', true)) : ?>
    <?php get_template_part('template-parts/statistik'); ?>
  <?php endif; ?>

  <?php get_template_part('template-parts/sambutan'); ?>

  <?php if (get_theme_mod('srtema_show_sec_kompetensi', true)) : ?>
    <?php get_template_part('template-parts/kompetensi'); ?>
  <?php endif; ?>

  <?php if (get_theme_mod('srtema_show_sec_berita_pengumuman', true)) : ?>
  <section id="berita-pengumuman" class="section section-light">
    <div class="container">
      <div class="row g-4 news-announcement-grid">
        <div class="col-lg-8">
          <?php get_template_part('template-parts/berita'); ?>
        </div>
        <div class="col-lg-4">
          <?php get_template_part('template-parts/pengumuman'); ?>
        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if (get_theme_mod('srtema_show_sec_agenda', true)) : ?>
    <?php get_template_part('template-parts/agenda'); ?>
  <?php endif; ?>

  <?php if (get_theme_mod('srtema_show_sec_layanan', true)) : ?>
    <?php get_template_part('template-parts/layanan'); ?>
  <?php endif; ?>

  <?php if (get_theme_mod('srtema_show_sec_galeri_video', true)) : ?>
  <div id="galeri-video" class="home-gallery-video">
    <?php get_template_part('template-parts/galeri'); ?>
    <?php get_template_part('template-parts/video'); ?>
  </div>
  <?php endif; ?>

  <?php if (get_theme_mod('srtema_show_sec_partner_cta', true)) : ?>
  <div id="partner-cta" class="home-partner-cta">
    <?php get_template_part('template-parts/partner'); ?>
    <?php get_template_part('template-parts/cta'); ?>
  </div>
  <?php endif; ?>

</main>

<?php get_footer(); ?>
