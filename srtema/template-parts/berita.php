<div class="news-section" id="berita">
  <div class="section-heading">
    <div><span class="kicker">INFORMASI TERKINI</span><h2 class="section-title">Berita Terbaru</h2></div>
    <a class="text-link" href="<?php echo esc_url(home_url('/berita/')); ?>">Lihat Semua <span aria-hidden="true">→</span></a>
  </div>
  <div class="row g-4">
    <?php
    $q = new WP_Query(array('post_type'=>'post','posts_per_page'=>3,'ignore_sticky_posts'=>true));
    if($q->have_posts()): while($q->have_posts()):$q->the_post(); ?>
      <div class="col-md-6 col-lg-4">
        <article class="news-card card h-100">
          <a href="<?php the_permalink(); ?>" class="news-image"><?php if(has_post_thumbnail()) the_post_thumbnail('smti-card'); else echo '<span class="placeholder-image">SMTI</span>'; ?></a>
          <div class="news-card-content"><small><?php echo esc_html(get_the_date()); ?></small><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p><?php echo esc_html(wp_trim_words(get_the_excerpt(),18)); ?></p></div>
        </article>
      </div>
    <?php endwhile; wp_reset_postdata(); else: ?>
      <div class="col-12"><div class="empty-state card p-4"><h3>Belum ada berita</h3><p>Tambahkan posting dari menu Posts/Pos pada dashboard WordPress.</p></div></div>
    <?php endif; ?>
  </div>
</div>
