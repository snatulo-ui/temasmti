<?php get_header(); ?>
<main id="primary" class="site-main">
  <div class="container section">
    <?php smti_breadcrumbs(); ?>
    <?php while (have_posts()) : the_post(); ?>
      <article class="page-content">
        <h1 class="single-title"><?php the_title(); ?></h1>
        <?php if (has_post_thumbnail()) : ?><div class="single-featured"><?php the_post_thumbnail('full'); ?></div><?php endif; ?>
        <div class="entry-content"><?php the_content(); ?></div>
      </article>
    <?php endwhile; ?>
  </div>
</main>
<?php get_footer(); ?>
