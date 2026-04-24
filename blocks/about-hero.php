<?php
/**
 * ACF Block: About Hero
 */
$subtitle      = get_field( 'ah_subtitle' )     ?: 'About us';
$title         = get_field( 'ah_title' )         ?: 'Headline goes here';
$title_tag     = get_field( 'ah_title_tag' )    ?: 'h2';
$circle_small  = get_field( 'ah_circle_small' ) ?: 'small circle text';
$circle_big    = get_field( 'ah_circle_big' )   ?: 'big circle text';
$locations     = get_field( 'ah_locations' );
?>
<section class="about_us_section">
    <div class="container">
        <div class="hero_about_us_container">
            <div class="sub_title"><?php echo esc_html( $subtitle ); ?></div>
            <div>
                <?php harvest_poultry_heading( $title, $title_tag ); ?>
            </div>
            <div class="fly_content">
                <div class="fly_sercle"><?php echo nl2br( esc_html( $circle_small ) ); ?></div>
                <div class="big_sercle"><?php echo esc_html( $circle_big ); ?></div>
            </div>
        </div>
        <?php if ( $locations ) : ?>
        <div class="about_us_yellow_container">
            <?php
            $loc_title = get_field( 'ah_locations_title' ) ?: 'Locations heading';
            ?>
            <h3><?php echo esc_html( $loc_title ); ?></h3>
            <ul class="location">
                <?php foreach ( $locations as $loc ) : ?>
                <li>
                    <div class="location_city"><?php echo esc_html( $loc['loc_region'] ); ?></div>
                    <p><?php echo esc_html( $loc['loc_cities'] ); ?></p>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>
    </div>
</section>
