<?php
/**
 * The template for displaying the footer
 *
 * @package Harvest_Poultry
 */
?>

</main>

<footer>
    <div class="container">
        <div class="footer_container">
            <div class="footer_nav">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
                    <?php if ( has_custom_logo() ) :
                        $logo_id = get_theme_mod( 'custom_logo' );
                        $logo    = wp_get_attachment_image_src( $logo_id, 'full' );
                    ?>
                        <img src="<?php echo esc_url( $logo[0] ); ?>" alt="<?php bloginfo( 'name' ); ?>">
                    <?php else : ?>
                        <img src="<?php echo harvest_poultry_asset( 'logo.svg' ); ?>" alt="<?php bloginfo( 'name' ); ?>">
                    <?php endif; ?>
                </a>

                <?php wp_nav_menu( array(
                    'theme_location' => 'footer-menu',
                    'menu_class'     => 'footer_navigate',
                    'container'      => false,
                    'fallback_cb'    => 'harvest_poultry_fallback_footer_menu',
                ) ); ?>

                <?php get_template_part( 'template-parts/social-links' ); ?>
            </div>
            <div class="footer_bottom">
                <p><?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?></p>
                <?php
    $footer_rights = get_field( 'footer_rights', 'option' ) ?: 'Всі права захищені';
    if ( function_exists( 'pll__' ) ) { $footer_rights = pll__( $footer_rights ); }
?>
                <p><?php echo esc_html( $footer_rights ); ?></p>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
