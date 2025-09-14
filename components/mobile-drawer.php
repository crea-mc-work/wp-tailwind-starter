<?php
$menu = $args['menu'] ?? 'primary';

/* Offset sólo si hay admin bar (46px móvil / 32px desktop como fallback) */
$offset = is_admin_bar_showing()
  ? 'style="top: var(--wp-admin--admin-bar--height, 46px); height: calc(100% - var(--wp-admin--admin-bar--height, 46px));"'
  : '';
?>
<div id="mobileMenu" class="md:hidden fixed inset-0 z-[70] hidden" role="dialog" aria-modal="true">
  <!-- Backdrop -->
  <div id="mobileBackdrop"
       class="absolute inset-0 bg-black/40 opacity-0 transition-opacity"
       <?= $offset ?>></div>

  <!-- Panel -->
  <div id="mobilePanel"
       class="absolute right-0 top-0 h-full w-72 sm:w-80 max-w-[90%] bg-white shadow-xl
              translate-x-full transition-transform overflow-y-auto will-change-transform"
       <?= $offset ?>>
    <nav class="p-6" aria-label="<?= esc_attr__('Menú móvil','psi-theme'); ?>">
      <?php
      wp_nav_menu([
        'theme_location' => $menu,
        'container'      => false,
        'menu_class'     => 'm-0 p-0 list-none flex flex-col gap-4 text-lg',
        'fallback_cb'    => false,
      ]);
      ?>
    </nav>
  </div>
</div>
