<div class="announcement-section" id="pengumuman">
  <div class="section-heading">
    <div><span class="kicker">INFORMASI SEKOLAH</span><h2 class="section-title">Pengumuman</h2></div>
    <a class="text-link" href="<?php echo esc_url(home_url('/pengumuman/')); ?>">Lihat Semua <span aria-hidden="true">→</span></a>
  </div>
  <div class="announcement-list card">
    <?php
    $q = new WP_Query(array('post_type'=>'post','posts_per_page'=>4,'category_name'=>'pengumuman'));
    if($q->have_posts()): while($q->have_posts()):$q->the_post(); ?>
      <a class="announcement-item" href="<?php the_permalink(); ?>"><b><?php echo esc_html(get_the_date('d')); ?><small><?php echo esc_html(get_the_date('M')); ?></small></b><span><strong><?php the_title(); ?></strong><small><?php echo esc_html(get_the_date()); ?></small></span><i aria-hidden="true">→</i></a>
    <?php endwhile; wp_reset_postdata(); else: ?>
      <div class="announcement-empty"><strong>Belum ada pengumuman</strong><span>Informasi terbaru akan ditampilkan di sini.</span></div>
    <?php endif; ?>
  </div>
</div>
