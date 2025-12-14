<footer id="site-footer">
    <div class="footer-content">
        <!-- Instagram -->
        <a href="https://instagram.com/tonpseudo" target="_blank" class="instagram-link">
            Me suivre sur Instagram 
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/insta.webp" alt="Instagram Praxii Design">
        </a>

        <!-- Ligne fine -->
        <div class="separator"></div>

        <!-- Menu légal -->
        <nav class="footer-legal">
            <?php
            wp_nav_menu(array(
                'theme_location'  => 'menu_footer',
                'container'       => false,
                'menu_class'      => 'legal-menu',
                'fallback_cb'     => false,
                'depth'           => 1,
            ));
            ?>
        </nav>
    </div>
</footer>