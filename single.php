<?php
/**
 * The template for displaying all single posts
 *
 * @package Harvest_Poultry
 */

get_header();

while ( have_posts() ) :
    the_post();
?>

<section class="article_section">
    <div class="container">
        <div class="article_container">
            <?php
            $news_page_id = 11;
            if ( function_exists( 'pll_get_post' ) ) {
                $news_page_id = pll_get_post( $news_page_id ) ?: $news_page_id;
            }
            $back_label = get_field( 'prod_card_back_btn', 'option' ) ?: 'Назад';
            if ( function_exists( 'pll__' ) ) {
                $back_label = pll__( $back_label );
            }
            ?>
            <a href="<?php echo esc_url( get_permalink( $news_page_id ) ); ?>" class="back_btn">
                <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="11" cy="11" r="11" fill="#595C5F"/>
                    <path d="M13.161 6.93499L12.3653 6.13999L8.03101 10.4727C7.96114 10.5422 7.9057 10.6247 7.86786 10.7157C7.83003 10.8066 7.81055 10.9041 7.81055 11.0026C7.81055 11.1011 7.83003 11.1986 7.86786 11.2896C7.9057 11.3805 7.96114 11.4631 8.03101 11.5325L12.3653 15.8675L13.1603 15.0725L9.09226 11.0037L13.161 6.93499Z" fill="white"/>
                </svg>
                <span><?php echo esc_html( $back_label ); ?></span>
            </a>

            <div class="article_top">
                <?php if ( has_post_thumbnail() ) : ?>
                    <?php the_post_thumbnail( 'large', array( 'alt' => get_the_title() ) ); ?>
                <?php else : ?>
                    <img src="<?php echo harvest_poultry_asset( 'n1.jpg' ); ?>" alt="">
                <?php endif; ?>
                <div class="article_top_content">
                    <div class="article_time"><?php echo get_the_date( 'd.m.Y' ); ?></div>
                    <h1 class="article_title"><?php the_title(); ?></h1>
                </div>
            </div>

            <div class="block">
                <?php the_content(); ?>
            </div>
        </div>

        <?php
        // More articles
        $more_args = array(
            'post_type'      => 'post',
            'posts_per_page' => 3,
            'post__not_in'   => array( get_the_ID() ),
            'post_status'    => 'publish',
        );
        $more_query = new WP_Query( $more_args );
        if ( $more_query->have_posts() ) : ?>
        <div class="more_articles">
            <h3><?php echo esc_html( function_exists( 'pll__' ) ? pll__( 'Більше статей' ) : 'Більше статей' ); ?></h3>
            <div class="news_items">
                <?php while ( $more_query->have_posts() ) : $more_query->the_post(); ?>
                <a href="<?php the_permalink(); ?>" class="news_item">
                    <div class="news_img">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <?php the_post_thumbnail( 'medium', array( 'alt' => get_the_title() ) ); ?>
                        <?php else : ?>
                            <img src="<?php echo harvest_poultry_asset( 'n1.jpg' ); ?>" alt="">
                        <?php endif; ?>
                    </div>
                    <div class="news_content">
                        <div class="date"><?php echo get_the_date( 'd.m.Y' ); ?></div>
                        <div class="news_title"><?php the_title(); ?></div>
                        <p><?php echo wp_trim_words( get_the_excerpt(), 15 ); ?></p>
                    </div>
                </a>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php
endwhile;
get_footer();
