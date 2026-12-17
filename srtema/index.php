<?php get_header(); ?>
<main id="primary" class="site-main">
  <div class="container section">
    <?php if (have_posts()) : ?>
      <div class="row">
        <div class="col-lg-8">
          <?php while (have_posts()) : the_post(); ?>
            <article <?php post_class('post-card card mb-4'); ?>>
              <?php if (has_post_thumbnail()) : ?>
                <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('large'); ?></a>
              <?php endif; ?>
              <div class="p-4">
                <div class="post-meta"><?php echo esc_html(get_the_date()); ?> · <?php echo wp_kses_post(get_the_category_list(', ')); ?></div>
                <h2 class="h3"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <div><?php the_excerpt(); ?></div>
                <a class="btn btn-primary" href="<?php the_permalink(); ?>">Baca Selengkapnya →</a>
              </div>
            </article>
          <?php endwhile; ?>
          <?php the_posts_pagination(); ?>
        </div>
        <div class="col-lg-4"><?php get_sidebar(); ?></div>
      </div>
    <?php else : ?>
      <div class="empty-state card p-5"><h1>Belum ada konten</h1><p>Silakan tambahkan artikel dari dashboard WordPress.</p></div>
    <?php endif; ?>
  </div>
</main>
<?php get_footer(); ?>
