<section class="section" id="galeri">
  <div class="container">
    <div class="section-heading"><div><span class="kicker">DOKUMENTASI</span><h2 class="section-title">Galeri Kegiatan</h2></div><a href="<?php echo esc_url(home_url('/galeri/')); ?>">Lihat Semua →</a></div>
    <div class="gallery-grid">
      <?php for($i=1;$i<=6;$i++): ?><div class="gallery-item gallery-<?php echo $i; ?>"><span>Galeri <?php echo $i; ?></span></div><?php endfor; ?>
    </div>
  </div>
</section>
