<?php
/*
Template Name: PPDB / SPMB
*/
get_header(); ?>
<main id="primary" class="site-main">
  <section class="page-hero"><div class="container"><span class="kicker">PENERIMAAN PESERTA DIDIK BARU</span><h1>PPDB / SPMB SMK SMTI Banda Aceh</h1><p>Informasi pendaftaran, persyaratan, jadwal, dan pengumuman calon peserta didik.</p></div></section>
  <section class="section"><div class="container"><div class="row g-4">
    <?php foreach(array(
      array('01','Pendaftaran Online','Isi formulir pendaftaran dengan data yang benar dan lengkap.'),
      array('02','Verifikasi Berkas','Tim sekolah melakukan pemeriksaan dokumen pendaftaran.'),
      array('03','Seleksi','Ikuti rangkaian seleksi sesuai jadwal yang ditentukan.'),
      array('04','Pengumuman','Pantau hasil seleksi melalui website sekolah.')
    ) as $s): ?>
    <div class="col-md-6 col-lg-3"><div class="step-card card p-4"><span><?php echo esc_html($s[0]); ?></span><h3><?php echo esc_html($s[1]); ?></h3><p><?php echo esc_html($s[2]); ?></p></div></div>
    <?php endforeach; ?>
  </div><div class="ppdb-apply"><h2>Siap bergabung?</h2><p>Silakan gunakan sistem pendaftaran resmi sekolah.</p><a class="btn btn-yellow" href="#">Daftar Sekarang →</a></div></div></section>
</main>
<?php get_footer(); ?>
