<!-- Footer -->
<footer class="site-footer">
    <div class="container">
        <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?> - Tous droits réservés</p>
        <?php
        wp_nav_menu(array(
            'theme_location' => 'footer',
            'container' => false,
            'menu_class' => 'footer-menu',
            'fallback_cb' => false
        ));
        ?>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>