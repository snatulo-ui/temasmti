<?php
/*
Template Name: Galeri Kegiatan
*/
get_header(); ?>
<main id="primary" class="site-main">
  <section class="page-hero"><div class="container"><span class="kicker">DOKUMENTASI</span><h1>Galeri Kegiatan</h1><p>Dokumentasi kegiatan belajar, praktik, prestasi, dan aktivitas sekolah.</p></div></section>
  <section class="section"><div class="container"><div class="gallery-grid gallery-page"><?php for($i=1;$i<=12;$i++): ?><div class="gallery-item gallery-<?php echo (($i-1)%6)+1; ?>"><span>Kegiatan <?php echo $i; ?></span></div><?php endfor; ?></div></div></section>
</main>
<?php get_footer(); ?>
