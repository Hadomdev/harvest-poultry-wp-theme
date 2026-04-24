<?php
/**
 * ACF Block: Numbers / Counters
 */
$title     = get_field( 'num_title' )     ?: 'Company in numbers';
$title_tag = get_field( 'num_title_tag' ) ?: 'h2';
$items = get_field( 'num_items' );
?>
<section class="advantages">
    <div class="container">
        <div class="advantages_container">
            <?php harvest_poultry_heading( $title, $title_tag ); ?>
            <ul class="nums_items">
                <?php if ( $items ) : foreach ( $items as $item ) : ?>
                <li class="num_item">
                    <span class="num_current" data-target="<?php echo esc_attr( $item['num_value'] ); ?>">0</span>
                    <p><?php echo esc_html( $item['num_label'] ); ?></p>
                </li>
                <?php endforeach; else : ?>
                <li class="num_item"><span class="num_current" data-target="0">0</span><p>Stat A</p></li>
                <li class="num_item"><span class="num_current" data-target="0">0</span><p>Stat B</p></li>
                <li class="num_item"><span class="num_current" data-target="0">0</span><p>Stat C</p></li>
                <li class="num_item"><span class="num_current" data-target="0">0</span><p>Stat D</p></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</section>
