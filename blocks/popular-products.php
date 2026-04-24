<?php
/**
 * ACF Block: Popular Products
 * Показує 3 обрані продукти з CPT
 */
$title           = get_field( 'pp_title' )     ?: 'Популярні позиції';
$title_tag       = get_field( 'pp_title_tag' ) ?: 'h2';
$btn_text        = get_field( 'pp_btn_text' ) ?: 'Переглянути асортимент';
$btn_url         = get_field( 'pp_btn_url' )  ?: home_url( '/produktsiya/' );
$selected        = get_field( 'pp_products' );
$labels          = harvest_poultry_get_product_card_labels();

if ( $is_preview ) {
    ?>
    <section class="popular_section">
        <div class="container">
            <div class="popular_container">
                <?php harvest_poultry_heading( $title, $title_tag ); ?>
                <div class="popular_gallery">
                    <div class="popular_items">
                        <?php
                        $preview_items = array(
                            array( 'title' => 'Product A', 'img' => 'cart1.png' ),
                            array( 'title' => 'Product B', 'img' => 'cart2.png' ),
                            array( 'title' => 'Product C', 'img' => 'cart3.png' ),
                        );
                        foreach ( $preview_items as $item ) :
                        ?>
                        <div class="popular_item">
                            <div class="item_inner">
                                <div class="item_front">
                                    <div class="popular_item_img">
                                        <img src="<?php echo harvest_poultry_asset( $item['img'] ); ?>" alt="">
                                    </div>
                                    <div class="popular_item_bottom">
                                        <h3 class="popular_item_title"><?php echo esc_html( $item['title'] ); ?></h3>
                                        <span class="fake_btn"><?php echo esc_html( $labels['details_btn'] ); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <a href="<?php echo esc_url( $btn_url ); ?>" class="btn_primery"><?php echo esc_html( $btn_text ); ?></a>
                </div>
            </div>
        </div>
    </section>
    <?php
    return;
}

// Якщо продукти не обрані вручну — беремо 3 останніх
if ( $selected ) {
    $products = $selected;
} else {
    $query = new WP_Query( array(
        'post_type'      => 'product',
        'posts_per_page' => 3,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order date',
        'order'          => 'ASC',
    ) );
    $products = $query->posts;
    wp_reset_postdata();
}
?>
<section class="popular_section">
    <div class="container">
        <div class="popular_container">
            <?php harvest_poultry_heading( $title, $title_tag ); ?>
            <div class="popular_gallery">
                <?php if ( $products ) : ?>
                <div class="popular_items">
                    <?php foreach ( $products as $product ) :
                        $post_id = is_object( $product ) ? $product->ID : $product;
                        get_template_part( 'template-parts/product-card', null, array_merge( $labels, array(
                            'post_id' => $post_id,
                        ) ) );
                    endforeach; ?>
                </div>
                <?php endif; ?>
                <a href="<?php echo esc_url( $btn_url ); ?>" class="btn_primery"><?php echo esc_html( $btn_text ); ?></a>
            </div>
        </div>
    </div>
</section>
