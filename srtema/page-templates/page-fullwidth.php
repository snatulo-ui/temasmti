<?php
/*
Template Name: Fullwidth
Template Post Type: page
*/
get_header(); ?>
<main id="primary" class="site-main"><div class="container section"><?php smti_breadcrumbs(); ?><?php while(have_posts()):the_post(); ?><article><h1 class="single-title"><?php the_title(); ?></h1><div class="entry-content"><?php the_content(); ?></div></article><?php endwhile; ?></div></main>
<?php get_footer(); ?>
