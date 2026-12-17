<section class="section section-light" id="kompetensi">
  <div class="container">
    <div class="section-heading">
      <div><span class="kicker">PROGRAM KEAHLIAN</span><h2 class="section-title">Kompetensi Keahlian</h2><p class="section-desc">Program pembelajaran modern yang disesuaikan dengan kebutuhan industri nasional dan global.</p></div>
      <a class="btn btn-primary" href="<?php echo esc_url(home_url('/kompetensi-keahlian/')); ?>">Lihat Semua Program →</a>
    </div>
    <div class="row g-4 mt-2">
      <?php
      $programs = array(
        array('Teknik Kimia Industri','Menguasai proses pengolahan bahan menjadi produk bernilai tambah.','⚗'),
        array('Analisis Pengujian Laboratorium','Melakukan pengujian dan analisis secara akurat dan profesional.','⌬'),
        array('Teknik Mekanik Industri','Menguasai teknologi mekanik dan perawatan mesin industri.','⚙')
      );
      foreach($programs as $p): ?>
        <div class="col-md-6 col-lg-4"><article class="program-card card"><div class="program-photo program-<?php echo esc_attr(sanitize_title($p[0])); ?>"></div><div class="program-icon"><?php echo esc_html($p[2]); ?></div><div class="p-4 pt-5"><h3><?php echo esc_html($p[0]); ?></h3><p><?php echo esc_html($p[1]); ?></p></div></article></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
