<?php
/**
 * ACF Block: Stores Map
 * Google Maps embed + dynamic store list from 'store' CPT
 */
$title     = get_field( 'sm_title' )     ?: 'Наші фірмові магазини';
$title_tag = get_field( 'sm_title_tag' ) ?: 'h2';
$map_embed = get_field( 'sm_map_embed' ) ?: 'https://www.google.com/maps/d/embed?mid=1a0u_ltNHBsj5TBWSwCO1rrL2Pk7V1EI&ehbc=2E312F';
$anchor    = ! empty( $block['anchor'] ) ? ' id="' . esc_attr( $block['anchor'] ) . '"' : '';

$stores = new WP_Query( array(
    'post_type'      => 'store',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'orderby'        => 'title',
    'order'          => 'ASC',
) );

// Group stores by region (taxonomy term)
$grouped = array();
if ( $stores->have_posts() ) {
    while ( $stores->have_posts() ) {
        $stores->the_post();
        $store_id = get_the_ID();
        $terms    = get_the_terms( $store_id, 'store_region' );
        $region_slug  = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->slug : 'other';
        $region_label = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : ( function_exists( 'pll__' ) ? pll__( 'Інше' ) : 'Інше' );
        $grouped[ $region_slug ]['label']    = $region_label;
        $grouped[ $region_slug ]['stores'][] = array(
            'address'      => get_field( 'store_address', $store_id ),
            'address_note' => get_field( 'store_address_note', $store_id ),
            'map_url'      => get_field( 'store_map_url', $store_id ),
        );
    }
    wp_reset_postdata();
}
?>
<section class="map_section"<?php echo $anchor; ?>>
    <div class="container">
        <?php harvest_poultry_heading( $title, $title_tag ); ?>
        <div class="map_box">
            <iframe
                src="<?php echo esc_url( $map_embed ); ?>"
                width="640"
                height="480"
                allowfullscreen=""
                loading="lazy"
            ></iframe>
        </div>
        <?php if ( $grouped ) : ?>
        <div class="filter_map">
            <ul class="filter_category">
                <li class="active" data-filter="all"><?php echo esc_html( function_exists( 'pll__' ) ? pll__( 'Всі магазини' ) : 'Всі магазини' ); ?></li>
                <?php foreach ( $grouped as $region_key => $region_data ) : ?>
                <li data-filter="<?php echo esc_attr( $region_key ); ?>">
                    <?php echo esc_html( $region_data['label'] ); ?>
                </li>
                <?php endforeach; ?>
            </ul>
            <div class="filter_result">
                <ul class="filter_result_items" data-region="all">
                    <?php foreach ( $grouped as $region_data ) :
                        foreach ( $region_data['stores'] as $store ) : ?>
                    <li>
                        <?php if ( $store['map_url'] ) : ?>
                        <a href="<?php echo esc_url( $store['map_url'] ); ?>" target="_blank" rel="noopener" class="store_item_link">
                        <?php endif; ?>
                            <p>
                                <span><?php echo esc_html( $store['address'] ); ?></span>
                                <?php if ( $store['address_note'] ) : ?>
                                (<?php echo esc_html( $store['address_note'] ); ?>)
                                <?php endif; ?>
                            </p>
                            <span class="map_sercle"><?php echo esc_html( function_exists( 'pll__' ) ? pll__( 'Мапа' ) : 'Мапа' ); ?></span>
                        <?php if ( $store['map_url'] ) : ?>
                        </a>
                        <?php endif; ?>
                    </li>
                    <?php endforeach; endforeach; ?>
                </ul>
                <?php foreach ( $grouped as $region_key => $region_data ) : ?>
                <ul class="filter_result_items" data-region="<?php echo esc_attr( $region_key ); ?>" style="display:none">
                    <?php foreach ( $region_data['stores'] as $store ) : ?>
                    <li>
                        <?php if ( $store['map_url'] ) : ?>
                        <a href="<?php echo esc_url( $store['map_url'] ); ?>" target="_blank" rel="noopener" class="store_item_link">
                        <?php endif; ?>
                            <p>
                                <span><?php echo esc_html( $store['address'] ); ?></span>
                                <?php if ( $store['address_note'] ) : ?>
                                (<?php echo esc_html( $store['address_note'] ); ?>)
                                <?php endif; ?>
                            </p>
                            <span class="map_sercle"><?php echo esc_html( function_exists( 'pll__' ) ? pll__( 'Мапа' ) : 'Мапа' ); ?></span>
                        <?php if ( $store['map_url'] ) : ?>
                        </a>
                        <?php endif; ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php endforeach; ?>
            </div>
        </div>
        <?php else : ?>
        <div class="filter_map">
            <div class="filter_result">
                <ul class="filter_result_items">
                    <li><p><span><?php echo esc_html( function_exists( 'pll__' ) ? pll__( 'Адреси магазинів незабаром' ) : 'Адреси магазинів незабаром' ); ?></span></p></li>
                </ul>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>
