<?php
/**
 * Template Part: News Item
 * Requires global $post set via the_post()
 */
?>
<a href="<?php the_permalink(); ?>" class="news_item">
    <div class="news_img">
        <?php if ( has_post_thumbnail() ) : ?>
            <?php the_post_thumbnail( 'medium', array( 'alt' => get_the_title() ) ); ?>
        <?php else : ?>
            <img src="<?php echo esc_url( harvest_poultry_asset( 'n1.jpg' ) ); ?>" alt="">
        <?php endif; ?>
    </div>
    <div class="news_content">
        <div class="date"><?php echo get_the_date( 'd.m.Y' ); ?></div>
        <div class="news_title"><?php the_title(); ?></div>
        <p><?php echo wp_trim_words( get_the_excerpt(), 20 ); ?></p>
    </div>
</a>
