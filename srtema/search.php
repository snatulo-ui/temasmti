<?php get_header(); ?>
<main id="primary" class="site-main">
  <div class="container section">
    <span class="kicker">PENCARIAN</span>
    <h1 class="section-title">Hasil pencarian: <?php echo esc_html(get_search_query()); ?></h1>
    <div class="row mt-4">
      <div class="col-lg-8">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
          <article class="post-list card mb-4">
            <?php if (has_post_thumbnail()) : ?><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('medium_large'); ?></a><?php endif; ?>
            <div class="p-4"><h2 class="h3"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></div>
          </article>
        <?php endwhile; the_posts_pagination(); else: ?><p>Tidak ditemukan hasil yang sesuai.</p><?php endif; ?>
      </div>
      <div class="col-lg-4"><?php get_sidebar(); ?></div>
    </div>
  </div>
</main>
<?php get_footer(); ?>
