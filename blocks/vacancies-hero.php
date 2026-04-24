<?php
/**
 * ACF Block: Vacancies Hero
 */
$label    = get_field( 'vh_label' )    ?: 'Вакансії';
$title         = get_field( 'vh_title' );
$title_tag     = get_field( 'vh_title_tag' ) ?: 'h2';
$title_colored = get_field( 'vh_title_colored' );
$text     = get_field( 'vh_text' );
$image    = get_field( 'vh_image' );
$benefits = get_field( 'vh_benefits' );
$btn_text = get_field( 'vh_btn_text' ) ?: 'Переглянути вакансії';
$btn_url  = get_field( 'vh_btn_url' );
$img_src  = $image ? $image['url'] : harvest_poultry_asset( 'vac.png' );
?>
<section class="vacancies_section">
    <div class="container">
        <div class="vacancies_hero">
            <div class="vacancies_hero_content">
                <div class="sub_title"><?php echo esc_html( $label ); ?></div>
                <?php if ( $title || $title_colored ) :
                    $allowed_tags = array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div' );
                    $tag = in_array( $title_tag, $allowed_tags, true ) ? $title_tag : 'h2';
                ?>
                <<?php echo $tag; ?>>
                    <?php echo esc_html( $title ); ?>
                    <?php if ( $title_colored ) : ?><span><?php echo esc_html( $title_colored ); ?></span><?php endif; ?>
                </<?php echo $tag; ?>>
                <?php endif; ?>
                <?php if ( $text ) : ?>
                <p><?php echo esc_html( $text ); ?></p>
                <?php endif; ?>
            </div>
            <div class="vacancies_hero_img">
                <img src="<?php echo esc_url( $img_src ); ?>" alt="">
            </div>
        </div>
        <?php if ( $benefits ) : ?>
        <ul class="vacancies_items">
            <?php foreach ( $benefits as $benefit ) : ?>
            <li class="vacancies_item">
                <h4><?php echo esc_html( $benefit['ben_title'] ); ?></h4>
                <p><?php echo esc_html( $benefit['ben_text'] ); ?></p>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>
        <?php if ( $btn_url ) : ?>
        <div class="more_vacancies">
            <a href="<?php echo esc_url( $btn_url ); ?>" class="btn_primery" target="_blank" rel="noopener"><?php echo esc_html( $btn_text ); ?></a>
        </div>
        <?php endif; ?>
    </div>
</section>
