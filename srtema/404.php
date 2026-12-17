<?php get_header(); ?>
<main id="primary" class="site-main">
  <div class="container section text-center">
    <div class="error-404 card p-5">
      <span class="kicker">404</span>
      <h1 class="section-title">Halaman Tidak Ditemukan</h1>
      <p>Halaman yang Anda cari mungkin telah dipindahkan atau tidak tersedia.</p>
      <a class="btn btn-primary" href="<?php echo esc_url(home_url('/')); ?>">Kembali ke Beranda</a>
    </div>
  </div>
</main>
<?php get_footer(); ?>
