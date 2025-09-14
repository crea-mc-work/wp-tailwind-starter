<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
// Montamos componentes y les pasamos args
get_template_part('components/header-bar',   null, ['menu' => 'primary']);
get_template_part('components/mobile-drawer',null, ['menu' => 'primary']);
