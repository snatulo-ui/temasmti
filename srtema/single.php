<?php get_header(); ?>
<main id="primary" class="site-main">
  <div class="container section">
    <?php smti_breadcrumbs(); ?>
    <div class="row">
      <article class="col-lg-8">
        <?php while (have_posts()) : the_post(); ?>
          <div class="single-post">
            <div class="post-meta"><?php echo esc_html(get_the_date()); ?> · <?php the_category(', '); ?></div>
            <h1 class="single-title"><?php the_title(); ?></h1>
            <?php if (has_post_thumbnail()) : ?><div class="single-featured"><?php the_post_thumbnail('full'); ?></div><?php endif; ?>
            <div class="entry-content"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
          </div>
        <?php endwhile; ?>
      </article>
      <div class="col-lg-4"><?php get_sidebar(); ?></div>
    </div>
  </div>
</main>
<?php get_footer(); ?>
