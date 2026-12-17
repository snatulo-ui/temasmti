<?php get_header(); ?>
<main id="primary" class="site-main">
  <div class="container section">
    <?php smti_breadcrumbs(); ?>
    <header class="archive-header">
      <span class="kicker">INFORMASI TERKINI</span>
      <h1 class="section-title"><?php single_post_title(); ?></h1>
    </header>
    <div class="row">
      <div class="col-lg-8">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
          <article class="post-list card mb-4">
            <?php if (has_post_thumbnail()) : ?><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('large'); ?></a><?php endif; ?>
            <div class="p-4">
              <div class="post-meta"><?php echo esc_html(get_the_date()); ?></div>
              <h2 class="h3"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
              <?php the_excerpt(); ?>
              <a href="<?php the_permalink(); ?>" class="btn btn-primary">Baca →</a>
            </div>
          </article>
        <?php endwhile; else: ?>
          <p>Belum ada berita.</p>
        <?php endif; ?>
        <?php the_posts_pagination(); ?>
      </div>
      <div class="col-lg-4"><?php get_sidebar(); ?></div>
    </div>
  </div>
</main>
<?php get_footer(); ?>
