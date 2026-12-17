<?php get_header(); ?>
<main id="primary" class="site-main">
  <div class="container section">
    <?php smti_breadcrumbs(); ?>
    <span class="kicker">ARSIP</span>
    <h1 class="section-title"><?php the_archive_title(); ?></h1>
    <?php the_archive_description('<div class="section-desc">','</div>'); ?>
    <div class="row mt-4">
      <div class="col-lg-8">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
          <article class="post-list card mb-4">
            <?php if (has_post_thumbnail()) : ?><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('large'); ?></a><?php endif; ?>
            <div class="p-4"><div class="post-meta"><?php echo esc_html(get_the_date()); ?></div><h2 class="h3"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></div>
          </article>
        <?php endwhile; the_posts_pagination(); else: ?><p>Arsip belum memiliki konten.</p><?php endif; ?>
      </div>
      <div class="col-lg-4"><?php get_sidebar(); ?></div>
    </div>
  </div>
</main>
<?php get_footer(); ?>
