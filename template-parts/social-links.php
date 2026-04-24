<?php
/**
 * Template Part: Social Links
 */
$social_links = get_field( 'social_links', 'option' );
if ( $social_links ) :
?>
<ul class="social_items">
    <?php foreach ( $social_links as $social ) : ?>
    <li>
        <a href="<?php echo esc_url( $social['social_url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $social['social_name'] ); ?>">
            <?php if ( ! empty( $social['social_icon']['ID'] ) ) :
                harvest_poultry_inline_svg( $social['social_icon']['ID'] );
            endif; ?>
        </a>
    </li>
    <?php endforeach; ?>
</ul>
<?php endif; ?>
