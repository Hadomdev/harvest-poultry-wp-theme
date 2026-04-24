<?php
/**
 * Template Part: Product Card
 *
 * @param int    $args['post_id']
 * @param string $args['details_btn']
 * @param string $args['back_btn']
 * @param string $args['nutrition_title']
 */
$post_id         = $args['post_id'] ?? get_the_ID();
$details_btn     = $args['details_btn'] ?? 'Деталі';
$back_btn        = $args['back_btn'] ?? 'Назад';
$nutrition_title = $args['nutrition_title'] ?? 'Харчова цінність на 100гр';

$img_id     = get_post_thumbnail_id( $post_id );
$img_url    = $img_id ? wp_get_attachment_image_url( $img_id, 'medium' ) : harvest_poultry_asset( 'cart1.png' );
$img_alt    = $img_id ? get_post_meta( $img_id, '_wp_attachment_image_alt', true ) : '';
$name       = get_the_title( $post_id );
$back_type  = get_field( 'prod_back_type', $post_id );
$proteins   = get_field( 'prod_proteins', $post_id );
$fats       = get_field( 'prod_fats', $post_id );
$carbs      = get_field( 'prod_carbs', $post_id );
$kcal       = get_field( 'prod_kcal', $post_id );
$back_text  = get_field( 'prod_back_text', $post_id );
$terms      = get_the_terms( $post_id, 'product_cat' );
$term_slugs = $terms && ! is_wp_error( $terms ) ? implode( ' ', wp_list_pluck( $terms, 'slug' ) ) : '';
?>
<div class="popular_item" data-category="<?php echo esc_attr( $term_slugs ); ?>">
    <div class="item_inner">
        <div class="item_front">
            <div class="popular_item_img">
                <img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $img_alt ?: $name ); ?>">
            </div>
            <div class="popular_item_bottom">
                <h3 class="popular_item_title"><?php echo esc_html( $name ); ?></h3>
                <span class="fake_btn"><?php echo esc_html( $details_btn ); ?></span>
            </div>
        </div>
        <div class="item_back">
            <?php if ( $back_type && $back_text ) : ?>
            <div class="item_back_text">
                <p><?php echo esc_html( $back_text ); ?></p>
            </div>
            <?php else : ?>
            <div>
                <p><?php echo esc_html( $nutrition_title ); ?></p>
                <ul>
                    <li>
                        <span class="name_info"><?php echo esc_html( function_exists( 'pll__' ) ? pll__( 'Білки' ) : 'Білки' ); ?></span>
                        <span class="current_info"><?php echo esc_html( $proteins ?: '—' ); ?></span>
                    </li>
                    <li>
                        <span class="name_info"><?php echo esc_html( function_exists( 'pll__' ) ? pll__( 'Жири' ) : 'Жири' ); ?></span>
                        <span class="current_info"><?php echo esc_html( $fats ?: '—' ); ?></span>
                    </li>
                    <li>
                        <span class="name_info"><?php echo esc_html( function_exists( 'pll__' ) ? pll__( 'Вуглеводи' ) : 'Вуглеводи' ); ?></span>
                        <span class="current_info"><?php echo esc_html( $carbs ?: '—' ); ?></span>
                    </li>
                    <li>
                        <span class="name_info"><?php echo esc_html( function_exists( 'pll__' ) ? pll__( 'кКал' ) : 'кКал' ); ?></span>
                        <span class="current_info"><?php echo esc_html( $kcal ?: '—' ); ?></span>
                    </li>
                </ul>
            </div>
            <?php endif; ?>
            <div class="popular_item_bottom">
                <h3 class="popular_item_title"><?php echo esc_html( $name ); ?></h3>
                <span class="fake_btn"><?php echo esc_html( $back_btn ); ?></span>
            </div>
        </div>
    </div>
</div>
