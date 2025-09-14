<?php get_header(); ?>

<main class="max-w-7xl mx-auto p-6">
  <?php if (have_posts()) : while (have_posts()) : the_post(); the_content(); endwhile; endif; ?>
</main>

<?php get_footer(); ?>