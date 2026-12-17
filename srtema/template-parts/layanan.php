<section class="section section-light" id="layanan">
  <div class="container">
    <div class="section-heading"><div><span class="kicker">LAYANAN KAMI</span><h2 class="section-title">Layanan Sekolah</h2><p class="section-desc">Berbagai layanan untuk mendukung proses belajar, administrasi, dan informasi sekolah.</p></div><a href="<?php echo esc_url(home_url('/layanan/')); ?>">Lihat Semua →</a></div>
    <div class="row g-3 mt-2">
      <?php foreach(array(
        array('PPDB / SPMB Online','▣','/ppdb/'),array('E-Raport','▤','#'),array('Pembayaran SPP','▣','#'),
        array('Perpustakaan','▧','#'),array('Bimbingan Konseling','♧','#'),array('Layanan Informasi','▤','/ppid/')
      ) as $s): ?>
      <div class="col-6 col-md-4 col-lg-2"><a class="service-card card" href="<?php echo esc_url(home_url($s[2])); ?>"><span><?php echo esc_html($s[1]); ?></span><b><?php echo esc_html($s[0]); ?></b></a></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
