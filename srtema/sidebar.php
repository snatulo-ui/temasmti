<?php if (is_active_sidebar('sidebar-1')) : ?>
<aside class="sidebar">
  <?php dynamic_sidebar('sidebar-1'); ?>
</aside>
<?php else : ?>
<aside class="sidebar">
  <div class="widget card p-4">
    <h3 class="widget-title">Informasi Terbaru</h3>
    <ul class="latest-list">
      <?php
      $q = new WP_Query(array('post_type'=>'post','posts_per_page'=>5));
      while($q->have_posts()):$q->the_post();
      ?>
      <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a><small><?php echo esc_html(get_the_date()); ?></small></li>
      <?php endwhile; wp_reset_postdata(); ?>
    </ul>
  </div>
</aside>
<?php endif; ?>
