<?php
/**
 * ACF Block: Hero
 */
$title       = get_field( 'hero_title' )     ?: 'Hero title';
$title_tag   = get_field( 'hero_title_tag' ) ?: 'h1';
$subtitle    = get_field( 'hero_subtitle' )  ?: 'Hero subtitle';
$btn_text = get_field( 'hero_btn_text' ) ?: 'Call to action';
$btn_url  = get_field( 'hero_btn_url' )  ?: home_url( '/products/' );
$image    = get_field( 'hero_image' );
$img_src  = $image ? $image['url'] : harvest_poultry_asset( 'hero.png' );
$img_alt  = $image ? $image['alt'] : '';
?>
<section class="hero_section">
    <div class="container">
        <div class="hero_container">
            <div>
                <?php harvest_poultry_heading( $title, $title_tag, 'title' ); ?>
                <h2 class="sub_title"><?php echo esc_html( $subtitle ); ?></h2>
                <a href="<?php echo esc_url( $btn_url ); ?>" class="btn_primery"><?php echo esc_html( $btn_text ); ?></a>
            </div>
            <div class="hero_img">
                <img src="<?php echo esc_url( $img_src ); ?>" alt="<?php echo esc_attr( $img_alt ); ?>" fetchpriority="high" loading="eager">
            </div>
        </div>
    </div>
</section>
