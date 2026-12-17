<?php
$autoplay    = get_theme_mod('srtema_slider_autoplay', true) ? 'true' : 'false';
$interval    = absint(get_theme_mod('srtema_slider_interval', 5000));
if ($interval < 1000) { $interval = 5000; }
$slide_count = absint(get_theme_mod('srtema_slider_count', 3));
if ($slide_count < 1) { $slide_count = 1; }
if ($slide_count > 20) { $slide_count = 20; }

$default_slides = array(
    1 => array(
        'badge' => 'SMK SMTI BANDA ACEH',
        'title' => 'Mencetak Generasi Unggul, Siap Kerja, Berdaya Saing di Dunia Industri',
        'desc'  => 'Pendidikan vokasi berkualitas dengan kurikulum industri dan fasilitas praktik yang modern.',
        'btn'   => 'Kenali Kami',
        'url'   => home_url('/profil/'),
    ),
    2 => array(
        'badge' => 'FASILITAS MODERN',
        'title' => 'Laboratorium & Workshop Berstandar Industri Nasional',
        'desc'  => 'Mendukung pembelajaran berbasis praktik nyata untuk kesiapan kerja lulusan.',
        'btn'   => 'Lihat Kompetensi',
        'url'   => home_url('/#kompetensi'),
    ),
    3 => array(
        'badge' => 'PPDB / SPMB',
        'title' => 'Bergabung Bersama Kami Membangun Masa Depan Industri',
        'desc'  => 'Informasi pendaftaran peserta didik baru, jalur seleksi, dan jadwal penting.',
        'btn'   => 'Info PPDB',
        'url'   => home_url('/ppdb/'),
    ),
);

$active_slides = array();
for ($i = 1; $i <= $slide_count; $i++) {
    $d = isset($default_slides[$i]) ? $default_slides[$i] : array(
        'badge' => '',
        'title' => '',
        'desc'  => '',
        'btn'   => '',
        'url'   => '',
    );
    $default_img = ($i <= 3) ? get_template_directory_uri() . "/assets/images/hero-{$i}.jpg" : '';
    $img   = trim((string) get_theme_mod("srtema_slide_{$i}_image", $default_img));
    $badge = trim((string) get_theme_mod("srtema_slide_{$i}_badge", $d['badge']));
    $title = trim((string) get_theme_mod("srtema_slide_{$i}_title", $d['title']));
    $desc  = trim((string) get_theme_mod("srtema_slide_{$i}_desc", $d['desc']));
    $btn   = trim((string) get_theme_mod("srtema_slide_{$i}_btn_text", $d['btn']));
    $url   = trim((string) get_theme_mod("srtema_slide_{$i}_btn_url", $d['url']));

    // Tampilkan slide jika ada gambar atau judul (slide 1 selalu tampil jika default)
    if ($img !== '' || $title !== '' || $i === 1) {
        $active_slides[] = array(
            'img'   => $img,
            'badge' => $badge,
            'title' => $title,
            'desc'  => $desc,
            'btn'   => $btn,
            'url'   => $url,
        );
    }
}
$total_active = count($active_slides);
?>
<section class="hero-section hero-slider-enabled" aria-label="<?php esc_attr_e('Sorotan sekolah','smti-modern'); ?>" data-autoplay="<?php echo esc_attr($autoplay); ?>" data-interval="<?php echo esc_attr($interval); ?>">
  <?php foreach ($active_slides as $idx => $s) :
    $has_text   = ($s['badge'] !== '' || $s['title'] !== '' || $s['desc'] !== '');
    $has_button = ($s['btn'] !== '');
    $has_copy   = ($has_text || $has_button);
    $btn_href   = ($s['url'] !== '') ? $s['url'] : '#';
  ?>
  <div class="hero-slide <?php echo $idx === 0 ? 'active' : ''; ?>" aria-hidden="<?php echo $idx === 0 ? 'false' : 'true'; ?>" <?php echo $s['img'] !== '' ? 'style="background-image:url(\''.esc_url($s['img']).'\');"' : ''; ?>>
    <?php if ($has_copy) : ?>
    <div class="hero-overlay"></div>
    <div class="container hero-content">
      <div class="hero-copy">
        <?php if ($s['badge'] !== '') : ?><span class="hero-badge"><?php echo esc_html($s['badge']); ?></span><?php endif; ?>
        <?php if ($s['title'] !== '') : ?><h1><?php echo esc_html($s['title']); ?></h1><?php endif; ?>
        <?php if ($s['desc'] !== '') : ?><p><?php echo esc_html($s['desc']); ?></p><?php endif; ?>
        <?php if ($has_button) : ?>
        <div class="hero-actions">
          <a class="btn btn-yellow" href="<?php echo esc_url($btn_href); ?>"><?php echo esc_html($s['btn']); ?> →</a>
        </div>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
  <?php endforeach; ?>
  <?php if ($total_active > 1) : ?>
  <div class="hero-dots" role="group" aria-label="<?php esc_attr_e('Pilih slide','smti-modern'); ?>">
    <?php for ($k = 0; $k < $total_active; $k++) : ?>
      <button type="button" class="hero-dot <?php echo $k === 0 ? 'active' : ''; ?>" aria-label="<?php echo esc_attr(sprintf(__('Tampilkan slide %d','smti-modern'), $k + 1)); ?>" aria-current="<?php echo $k === 0 ? 'true' : 'false'; ?>"></button>
    <?php endfor; ?>
  </div>
  <button class="hero-arrow hero-prev" type="button" aria-label="<?php esc_attr_e('Slide sebelumnya','smti-modern'); ?>">‹</button>
  <button class="hero-arrow hero-next" type="button" aria-label="<?php esc_attr_e('Slide berikutnya','smti-modern'); ?>">›</button>
  <?php endif; ?>
</section>
