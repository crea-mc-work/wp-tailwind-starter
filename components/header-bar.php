<?php
$menu = $args['menu'] ?? 'primary';
?>
<header class="site-header sticky top-0 z-50 bg-white border-b">
  <div class="max-w-6xl mx-auto h-16 px-4 flex items-center justify-between gap-6">
    <!-- Logo -->
    <a href="<?= esc_url(home_url('/')); ?>" class="text-xl font-semibold">
      <?= esc_html(get_bloginfo('name')); ?>
    </a>

    <!-- Menú Desktop -->
    <nav class="hidden md:block" aria-label="<?=
      esc_attr__('Menú principal','psi'); ?>">
      <?php
      wp_nav_menu([
        'theme_location' => $menu,
        'container'      => false,
        'menu_class'     => 'm-0 p-0 list-none flex items-center gap-6',
        'fallback_cb'    => false,
      ]);
      ?>
    </nav>

    <!-- Botón hamburguesa (móvil) -->
    <button id="menuToggle"
            class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-2"
            aria-controls="mobileMenu" aria-expanded="false"
            aria-label="<?= esc_attr__('Abrir menú','psi'); ?>">
      <svg id="iconOpen" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
      </svg>
      <svg id="iconClose" class="h-6 w-6 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
      </svg>
    </button>
  </div>
</header>
