  <footer class="site-footer">
    <div class="container footer-grid">
      <div class="footer-about">
        <div class="footer-brand"><span class="brand-mark">✥</span><span><strong><?php echo esc_html(get_theme_mod('smti_school_name','SMK SMTI')); ?></strong><b><?php echo esc_html(get_theme_mod('smti_school_city','BANDA ACEH')); ?></b></span></div>
        <p><?php echo esc_html(get_theme_mod('smti_footer_text','Menyiapkan generasi kompeten untuk Indonesia maju.')); ?></p>
        <div class="footer-socials">
          <?php
          foreach (array('facebook'=>'Facebook','instagram'=>'Instagram','youtube'=>'YouTube','tiktok'=>'TikTok') as $s => $label) {
            $url = get_theme_mod("srtema_social_{$s}", '');
            if (!empty($url)) {
              echo '<a href="'.esc_url($url).'" target="_blank" rel="noopener noreferrer">'.esc_html($label).'</a> ';
            }
          }
          ?>
        </div>
      </div>
      <div>
        <h4>Navigasi</h4>
        <?php wp_nav_menu(array('theme_location'=>'footer','container'=>false,'fallback_cb'=>false)); ?>
      </div>
      <div>
        <h4>Layanan</h4>
        <a href="<?php echo esc_url(home_url('/ppdb/')); ?>">PPDB / SPMB</a>
        <a href="<?php echo esc_url(home_url('/layanan/')); ?>">Layanan Sekolah</a>
        <a href="<?php echo esc_url(home_url('/perpustakaan/')); ?>">Perpustakaan</a>
        <a href="<?php echo esc_url(home_url('/ppid/')); ?>">PPID</a>
      </div>
      <div>
        <h4>Kontak Kami</h4>
        <p><?php echo nl2br(esc_html(get_theme_mod('smti_address','Jl. Tgk. Chik Ditiro No. 1, Banda Aceh, Aceh'))); ?></p>
        <p><?php echo esc_html(get_theme_mod('smti_phone','+62 8xx-xxxx-xxxx')); ?><br><?php echo esc_html(get_theme_mod('smti_email','info@smksmtiaceh.sch.id')); ?></p>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="container">
        <?php
        $custom_copy = get_theme_mod('srtema_footer_copyright', '');
        if (!empty($custom_copy)) {
          echo '<span>'.esc_html($custom_copy).'</span>';
        } else {
          echo '<span>© '.esc_html(wp_date('Y')).' '.esc_html(get_theme_mod('smti_school_name','SMK SMTI').' '.get_theme_mod('smti_school_city','BANDA ACEH')).'. All Rights Reserved.</span>';
        }
        ?>
        <span>Sitemap · Kebijakan Privasi · Disclaimer</span>
      </div>
    </div>
  </footer>
</div>

  <!-- Mobile App-Style Fixed Bottom Navigation Bar -->
  <nav class="mobile-bottom-nav" aria-label="Navigasi Bawah Mobile">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="mobile-nav-item <?php echo (is_front_page() || is_home()) ? 'active' : ''; ?>">
      <span class="mobile-nav-icon" aria-hidden="true">🏠</span>
      <span class="mobile-nav-label">Beranda</span>
    </a>
    <a href="<?php echo esc_url(home_url('/#berita-pengumuman')); ?>" class="mobile-nav-item">
      <span class="mobile-nav-icon" aria-hidden="true">📰</span>
      <span class="mobile-nav-label">Berita</span>
    </a>
    <a href="<?php echo esc_url(home_url('/ppdb/')); ?>" class="mobile-nav-item mobile-nav-cta">
      <span class="mobile-nav-icon" aria-hidden="true">📝</span>
      <span class="mobile-nav-label">PPDB</span>
    </a>
    <a href="<?php echo esc_url(home_url('/#layanan')); ?>" class="mobile-nav-item">
      <span class="mobile-nav-icon" aria-hidden="true">🛠️</span>
      <span class="mobile-nav-label">Layanan</span>
    </a>
    <a href="<?php echo esc_url(home_url('/kontak/')); ?>" class="mobile-nav-item">
      <span class="mobile-nav-icon" aria-hidden="true">📞</span>
      <span class="mobile-nav-label">Kontak</span>
    </a>
  </nav>

<?php wp_footer(); ?>
</body>
</html>
