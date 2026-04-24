<?php
/**
 * ACF Block: Quality
 */
$fly_image      = get_field( 'q_fly_image' );
$title          = get_field( 'q_title' );
$title_tag      = get_field( 'q_title_tag' ) ?: 'h2';
$title_line2    = get_field( 'q_title_line2' );
$title_colored  = get_field( 'q_title_colored' );
$intro          = get_field( 'q_intro' );
$features_title = get_field( 'q_features_title' );
$features       = get_field( 'q_features' );
$photo          = get_field( 'q_photo' );
$badges         = get_field( 'q_badges' );
$shop_title     = get_field( 'q_shop_title' );
$shop_btn_text  = get_field( 'q_shop_btn_text' ) ?: 'Наші фірмові магазини';
$shop_btn_url   = get_field( 'q_shop_btn_url' )  ?: home_url( '/mahazyny/' );
?>
<section class="quality_section">
    <div class="container">
        <div class="quality_container">
            <?php if ( $fly_image ) : ?>
            <img src="<?php echo esc_url( $fly_image['url'] ); ?>" alt="" class="quality_fly_img">
            <?php endif; ?>
            <div class="quality_content">
                <?php if ( $title || $title_line2 || $title_colored ) :
                    $allowed_tags = array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div' );
                    $tag = in_array( $title_tag, $allowed_tags, true ) ? $title_tag : 'h2';
                ?>
                <<?php echo $tag; ?>>
                    <?php echo esc_html( $title ); ?>
                    <?php if ( $title_line2 ) : ?><br><?php echo esc_html( $title_line2 ); ?><?php endif; ?>
                    <?php if ( $title_colored ) : ?> <span><?php echo esc_html( $title_colored ); ?></span><?php endif; ?>
                </<?php echo $tag; ?>>
                <?php endif; ?>
                <?php if ( $intro ) : ?>
                <p><?php echo esc_html( $intro ); ?></p>
                <?php endif; ?>
                <?php if ( $features_title ) : ?>
                <h4><?php echo esc_html( $features_title ); ?></h4>
                <?php endif; ?>
                <?php if ( $features ) : ?>
                <ul class="quality_items">
                    <?php foreach ( $features as $feat ) : ?>
                    <li class="quality_item">
                        <div class="quality_title"><?php echo esc_html( $feat['feat_title'] ); ?></div>
                        <p><?php echo esc_html( $feat['feat_text'] ); ?></p>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
            <?php if ( $photo ) : ?>
            <div class="img_quality">
                <img src="<?php echo esc_url( $photo['url'] ); ?>" alt="<?php echo esc_attr( $photo['alt'] ); ?>">
            </div>
            <?php endif; ?>
        </div>
        <?php if ( $badges ) : ?>
        <ul class="quality_list_items">
            <?php foreach ( $badges as $badge ) : ?>
            <li><span><?php echo esc_html( $badge['badge_text'] ); ?></span></li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>
        <?php if ( $shop_title ) : ?>
        <div class="quality_shop">
            <h2><?php echo esc_html( $shop_title ); ?></h2>
            <a href="<?php echo esc_url( $shop_btn_url ); ?>" class="btn_primery"><?php echo esc_html( $shop_btn_text ); ?></a>
        </div>
        <?php endif; ?>
    </div>
</section>
