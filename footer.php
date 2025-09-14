<?php /* Footer minimal */ ?>
<footer class="border-t bg-gray-50">
  <div class="max-w-6xl mx-auto px-4 h-14 flex items-center justify-between text-sm text-gray-600">
    <p>&copy; <?= date('Y'); ?> <?= esc_html(get_bloginfo('name')); ?>. Todos los derechos reservados.</p>
    <a href="#top" class="hover:text-blue-600">Volver arriba ↑</a>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
