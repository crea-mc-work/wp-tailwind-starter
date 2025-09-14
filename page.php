<?php get_header(); ?>

<main class="max-w-6xl mx-auto px-4 py-12">
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <h1 class="text-3xl md:text-4xl font-bold mb-6"><?php the_title(); ?></h1>
    <div class="prose max-w-none">
      <?php the_content(); ?>
    </div>
  <?php endwhile; endif; ?>
</main>

<?php get_footer(); ?>
