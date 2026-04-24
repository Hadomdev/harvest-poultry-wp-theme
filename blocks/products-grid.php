<?php
/**
 * ACF Block: Products Grid
 * Dynamic grid from 'product' CPT with category filter
 */
$title           = get_field( 'pg_title' )     ?: 'Products';
$title_tag       = get_field( 'pg_title_tag' ) ?: 'h2';
$per_page        = get_field( 'pg_per_page' ) ?: 9;
$btn_text        = get_field( 'pg_btn_text' ) ?: 'Load more';
$labels          = harvest_poultry_get_product_card_labels();
if ( function_exists( 'pll__' ) ) {
    $btn_text = pll__( $btn_text );
}

if ( $is_preview ) {
    ?>
    <section class="product_page">
        <div class="container">
            <?php harvest_poultry_heading( $title, $title_tag ); ?>
            <ul class="filter_product">
                <li class="active">All</li>
                <li>Category A</li>
                <li>Category B</li>
                <li>Category C</li>
            </ul>
            <div class="product_carts">
                <?php for ( $i = 0; $i < 3; $i++ ) : ?>
                <div class="popular_item">
                    <div class="item_inner">
                        <div class="item_front">
                            <div class="popular_item_img">
                                <img src="<?php echo harvest_poultry_asset( 'cart1.png' ); ?>" alt="">
                            </div>
                            <div class="popular_item_bottom">
                                <h3 class="popular_item_title">Product name</h3>
                                <span class="fake_btn">Details</span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endfor; ?>
            </div>
        </div>
    </section>
    <?php
    return;
}

$cat_order  = get_field( 'pg_cat_order' );
$categories = array();

if ( $cat_order ) {
    foreach ( $cat_order as $term_id ) {
        $term_id = intval( $term_id );
        if ( function_exists( 'pll_get_term' ) ) {
            $tr_id = pll_get_term( $term_id );
            if ( $tr_id ) {
                $term_id = $tr_id;
            }
        }
        $term = get_term( $term_id, 'product_cat' );
        if ( $term && ! is_wp_error( $term ) && $term->count > 0 ) {
            $categories[] = $term;
        }
    }
}

if ( empty( $categories ) ) {
    $categories = get_terms( array(
        'taxonomy'   => 'product_cat',
        'hide_empty' => true,
    ) );
}

// Збираємо всі ID продуктів у порядку категорій.
$ordered_ids = array();
if ( $cat_order && $categories ) {
    foreach ( $categories as $cat ) {
        $cat_posts = new WP_Query( array(
            'post_type'      => 'product',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'orderby'        => 'menu_order title',
            'order'          => 'ASC',
            'tax_query'      => array( array(
                'taxonomy' => 'product_cat',
                'field'    => 'term_id',
                'terms'    => $cat->term_id,
            ) ),
            'fields'         => 'ids',
        ) );
        foreach ( $cat_posts->posts as $pid ) {
            if ( ! in_array( $pid, $ordered_ids, true ) ) {
                $ordered_ids[] = $pid;
            }
        }
    }
}

$per_page_int = intval( $per_page );

if ( ! empty( $ordered_ids ) ) {
    $page_ids = array_slice( $ordered_ids, 0, $per_page_int );
    $products = new WP_Query( array(
        'post_type'      => 'product',
        'posts_per_page' => $per_page_int,
        'post__in'       => $page_ids,
        'orderby'        => 'post__in',
        'post_status'    => 'publish',
        'ignore_sticky_posts' => true,
    ) );
    $total_products = count( $ordered_ids );
} else {
    $products = new WP_Query( array(
        'post_type'      => 'product',
        'posts_per_page' => $per_page_int,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order title',
        'order'          => 'ASC',
    ) );
    $total_products = $products->found_posts;
}
?>
<section class="product_page">
    <div class="container">
        <?php harvest_poultry_heading( $title, $title_tag ); ?>
        <?php if ( ! is_wp_error( $categories ) && $categories ) : ?>
        <ul class="filter_product">
            <li class="active" data-filter="all"><?php echo esc_html( function_exists( 'pll__' ) ? pll__( 'Вся продукція' ) : 'Вся продукція' ); ?></li>
            <?php foreach ( $categories as $cat ) : ?>
            <li data-filter="<?php echo esc_attr( $cat->slug ); ?>"><?php echo esc_html( $cat->name ); ?></li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>

        <?php if ( $products->have_posts() ) : ?>
        <div class="product_carts">
            <?php while ( $products->have_posts() ) : $products->the_post();
                get_template_part( 'template-parts/product-card', null, array_merge( $labels, array(
                    'post_id' => get_the_ID(),
                ) ) );
            endwhile; wp_reset_postdata(); ?>
        </div>
        <?php if ( $total_products > $per_page_int ) : ?>
        <button class="btn_primery load-more-btn"
            data-page="2"
            data-per-page="<?php echo $per_page_int; ?>"
            <?php if ( ! empty( $ordered_ids ) ) : ?>data-cat-order="<?php echo esc_attr( implode( ',', wp_list_pluck( $categories, 'term_id' ) ) ); ?>"<?php endif; ?>
        >
            <?php echo esc_html( $btn_text ); ?>
        </button>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</section>
