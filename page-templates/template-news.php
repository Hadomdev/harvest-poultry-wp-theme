<?php
/**
 * Template Name: Новини
 * @package Harvest_Poultry
 */

$title          = get_field( 'news_title' ) ?: 'Новини';
$posts_per_page = (int) get_option( 'posts_per_page', 9 );

$news_query = new WP_Query( array(
    'post_type'      => 'post',
    'posts_per_page' => $posts_per_page,
    'paged'          => 1,
    'post_status'    => 'publish',
) );

get_header();
?>

<section class="news_section">
    <div class="container">
        <h2><?php echo esc_html( $title ); ?></h2>
        <div class="news_container">
            <div class="news_items" id="news-list">
                <?php if ( $news_query->have_posts() ) :
                    while ( $news_query->have_posts() ) :
                        $news_query->the_post();
                        get_template_part( 'template-parts/news-item' );
                    endwhile;
                    wp_reset_postdata();
                else :
                    for ( $i = 0; $i < 9; $i++ ) : ?>
                    <a href="#" class="news_item">
                        <div class="news_img">
                            <img src="<?php echo esc_url( harvest_poultry_asset( 'n1.jpg' ) ); ?>" alt="">
                        </div>
                        <div class="news_content">
                            <div class="date">22.02.2026</div>
                            <div class="news_title">Lörem ipsum tev nebel fabyll besa hexada</div>
                            <p>Lörem ipsum anasyling lås epigon plus europrer ost. Multism gona så vivil olyd fastän kvasigisk.</p>
                        </div>
                    </a>
                    <?php endfor;
                endif; ?>
            </div>
            <?php if ( $news_query->max_num_pages > 1 ) : ?>
            <a href="#" class="btn_primery" id="load-more-news"
               data-page="1"
               data-max="<?php echo intval( $news_query->max_num_pages ); ?>">
                <?php echo esc_html( function_exists( 'pll__' ) ? pll__( 'Показати більше' ) : 'Показати більше' ); ?>
            </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
