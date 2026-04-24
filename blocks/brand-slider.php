<?php
/**
 * ACF Block: Brand Slider
 */
$title     = get_field( 'bs_title' )     ?: 'Наш бренд';
$title_tag = get_field( 'bs_title_tag' ) ?: 'h2';
$slides = get_field( 'bs_slides' );
?>
<section class="brend_section">
    <div class="container">
        <?php harvest_poultry_heading( $title, $title_tag ); ?>
        <div class="swiper brendSwiper">
            <div class="swiper-wrapper">
                <?php if ( $slides ) : foreach ( $slides as $slide ) :
                    $icon   = $slide['slide_icon'];
                    $bg     = $slide['slide_bg'];
                    $text   = $slide['slide_text'];
                    $gray   = $slide['slide_gray'];
                    $bg_url = $bg ? $bg['url'] : harvest_poultry_asset( 's1.svg' );
                    $icon_url = $icon ? $icon['url'] : '';
                ?>
                <div class="swiper-slide">
                    <div class="slide_wrapper<?php echo $gray ? ' slide_wrapper_gray' : ''; ?>"
                         style="background-image: url(<?php echo esc_url( $bg_url ); ?>)">
                        <?php if ( $icon_url ) : ?>
                        <div class="icon_slide">
                            <img src="<?php echo esc_url( $icon_url ); ?>" alt="">
                        </div>
                        <?php endif; ?>
                        <p><?php echo esc_html( $text ); ?></p>
                    </div>
                </div>
                <?php endforeach; else : ?>
                <div class="swiper-slide">
                    <div class="slide_wrapper" style="background-image: url(<?php echo harvest_poultry_asset( 's1.svg' ); ?>)">
                        <div class="icon_slide"><img src="<?php echo harvest_poultry_asset( 'icon1.svg' ); ?>" alt=""></div>
                        <p>Додайте слайди в налаштуваннях блоку</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>
