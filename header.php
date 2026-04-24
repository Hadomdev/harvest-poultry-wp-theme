<?php
/**
 * The header for our theme
 *
 * @package Harvest_Poultry
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header>
    <div class="container">
        <div class="header_container">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
                <?php
                $lang     = function_exists( 'pll_current_language' ) ? pll_current_language() : 'uk';
                $logo_url = get_field( 'site_logo_' . $lang, 'option' );
                if ( ! $logo_url ) {
                    $logo_url = harvest_poultry_asset( 'logo.svg' );
                }
                ?>
                <img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php bloginfo( 'name' ); ?>">
            </a>
            <div class="nav_container">
                <nav class="header_nav">
                    <?php wp_nav_menu( array(
                        'theme_location' => 'menu-1',
                        'menu_class'     => 'menu',
                        'container'      => false,
                        'fallback_cb'    => 'harvest_poultry_fallback_menu',
                    ) ); ?>
                    <?php get_template_part( 'template-parts/social-links' ); ?>
                </nav>
                <?php if ( function_exists( 'pll_the_languages' ) ) : ?>
                <div class="lang_switcher">
                    <?php
                    $languages = pll_the_languages( array( 'raw' => 1 ) );
                    if ( $languages ) :
                        foreach ( $languages as $lang ) :
                            $class = $lang['current_lang'] ? 'lang_item lang_item--active' : 'lang_item';
                    ?>
                        <a href="<?php echo esc_url( $lang['url'] ); ?>" class="<?php echo $class; ?>" hreflang="<?php echo esc_attr( $lang['slug'] ); ?>">
                            <?php echo esc_html( strtoupper( $lang['slug'] ) ); ?>
                        </a>
                    <?php
                        endforeach;
                    endif;
                    ?>
                </div>
                <?php endif; ?>
                <div class="header_burger">
                    <span></span><span></span><span></span>
                </div>
            </div>
        </div>
    </div>
</header>

<main>
