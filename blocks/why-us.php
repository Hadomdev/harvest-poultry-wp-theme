<?php
/**
 * ACF Block: Why Us
 * Repeater слайдів — кожен fly_block
 */
$slides = get_field( 'wu_slides' );

// Fallback якщо слайди ще не додані
if ( ! $slides ) {
    $slides = array(
        array(
            'wu_slide_title'       => 'Чому Ми?',
            'wu_slide_text'        => '',
            'wu_slide_img_desktop' => false,
            'wu_slide_img_mobile'  => false,
        ),
    );
}
?>
<section class="why_us">
    <div class="why_us_container">
        <?php foreach ( $slides as $slide ) :
            $img_dec_src = ! empty( $slide['wu_slide_img_desktop'] )
                ? $slide['wu_slide_img_desktop']['url']
                : harvest_poultry_asset( 'chiken-full.png' );
            $img_mob_src = ! empty( $slide['wu_slide_img_mobile'] )
                ? $slide['wu_slide_img_mobile']['url']
                : harvest_poultry_asset( 'cheken.png' );
        ?>
        <div class="fly_block">
            <div class="fly_block_content">
                <?php harvest_poultry_heading( $slide['wu_slide_title'], $slide['wu_slide_title_tag'] ?: 'h2' ); ?>
                <?php if ( $slide['wu_slide_text'] ) : ?>
                <p><?php echo esc_html( $slide['wu_slide_text'] ); ?></p>
                <?php endif; ?>
            </div>
            <div class="fly_img">
                <img class="img_dec"    src="<?php echo esc_url( $img_dec_src ); ?>" alt="">
                <img class="img_mobile" src="<?php echo esc_url( $img_mob_src ); ?>" alt="">
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
