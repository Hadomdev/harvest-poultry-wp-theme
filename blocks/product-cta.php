<?php
/**
 * ACF Block: Product CTA
 */
$logo     = get_field( 'pcta_logo' );
$logo_url = get_field( 'pcta_logo_url' ) ?: home_url( '/' );
$title     = get_field( 'pcta_title' )     ?: 'Готові ковбаси';
$title_tag = get_field( 'pcta_title_tag' ) ?: 'h2';
$subtitle = get_field( 'pcta_subtitle' ) ?: 'на кожен смак';
$text     = get_field( 'pcta_text' );
$btn_text = get_field( 'pcta_btn_text' ) ?: 'Дізнатись більше';
$btn_url  = get_field( 'pcta_btn_url' )  ?: home_url( '/produktsiya/' );
$image    = get_field( 'pcta_image' );
?>
<section class="product_section">
    <div class="container">
        <div class="product_container">
            <div class="product_content">
                <?php if ( $logo ) : ?>
                <a href="<?php echo esc_url( $logo_url ); ?>" class="logo_zol" target="_blank" rel="noopener noreferrer">
                    <img src="<?php echo esc_url( $logo['url'] ); ?>" alt="<?php echo esc_attr( $logo['alt'] ); ?>">
                </a>
                <?php endif; ?>
                <?php harvest_poultry_heading( $title, $title_tag ); ?>
                <div class="mobile_sub_title"><?php echo esc_html( $subtitle ); ?></div>
                <?php if ( $text ) : ?>
                <p><?php echo esc_html( $text ); ?></p>
                <?php endif; ?>
                <a href="<?php echo esc_url( $btn_url ); ?>" class="btn_primery" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $btn_text ); ?></a>
            </div>
            <div class="product_img">
                <?php if ( $image ) : ?>
                <img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>">
                <?php else : ?>
                <img src="<?php echo harvest_poultry_asset( 'group.png' ); ?>" alt="">
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
