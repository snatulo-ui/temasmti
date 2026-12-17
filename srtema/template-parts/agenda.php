<section class="section" id="agenda">
  <div class="container">
    <div class="section-heading"><div><span class="kicker">JADWAL KEGIATAN</span><h2 class="section-title">Agenda Sekolah</h2></div><a href="<?php echo esc_url(home_url('/agenda/')); ?>">Lihat Semua →</a></div>
    <div class="agenda-grid">
      <?php foreach(array(
        array('10','Sep','Rapat Koordinasi Sekolah','08:00 WIB'),
        array('15','Sep','Kegiatan Praktik Industri','08:00 WIB'),
        array('20','Sep','Seminar Dunia Industri','09:00 WIB'),
        array('25','Sep','Kegiatan Ekstrakurikuler','14:00 WIB')
      ) as $a): ?>
      <article class="agenda-card card"><div class="agenda-date"><b><?php echo esc_html($a[0]); ?></b><span><?php echo esc_html($a[1]); ?></span></div><div><h3><?php echo esc_html($a[2]); ?></h3><small><?php echo esc_html($a[3]); ?></small></div></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
