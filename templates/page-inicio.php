<?php
/*
Template Name: Inicio (Diseño)
Template Post Type: page
*/
get_header(); ?>
<main class="max-w-6xl mx-auto px-4 py-12">
  <h1 class="text-4xl font-bold mb-6"><?php the_title(); ?></h1>
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <div class="prose max-w-none"><?php the_content(); ?></div>
  <?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>
