<?php
/**
 * ACF Blocks registration
 * @package Harvest_Poultry
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ===================================
// Block category in the editor
// ===================================
function harvest_poultry_block_category( $categories ) {
    return array_merge(
        array( array(
            'slug'  => 'harvest-poultry',
            'title' => __( 'Theme Blocks', 'harvest-poultry' ),
            'icon'  => 'carrot',
        ) ),
        $categories
    );
}
add_filter( 'block_categories_all', 'harvest_poultry_block_category', 10, 1 );

// ===================================
// ACF block registration
// ===================================
function harvest_poultry_register_acf_blocks() {
    if ( ! function_exists( 'acf_register_block_type' ) ) return;

    $blocks = array(

        array(
            'name'        => 'hero',
            'title'       => 'Hero section',
            'description' => 'Main page banner',
            'icon'        => 'cover-image',
            'keywords'    => array( 'hero', 'banner' ),
            'example'     => array( 'attributes' => array( 'mode' => 'preview', 'data' => array(
                'hero_title'    => 'Hero title',
                'hero_subtitle' => 'Hero subtitle',
                'hero_btn_text' => 'Call to action',
            ) ) ),
        ),

        array(
            'name'        => 'brand-slider',
            'title'       => 'Brand slider',
            'description' => 'Brand highlights slider',
            'icon'        => 'slides',
            'keywords'    => array( 'slider', 'brand' ),
            'example'     => array( 'attributes' => array( 'mode' => 'preview', 'data' => array(
                'bs_title'  => 'Our brand',
                'bs_slides' => array(
                    array( 'slide_icon' => false, 'slide_bg' => false, 'slide_text' => 'Brand highlight A', 'slide_gray' => false ),
                    array( 'slide_icon' => false, 'slide_bg' => false, 'slide_text' => 'Brand highlight B', 'slide_gray' => true  ),
                    array( 'slide_icon' => false, 'slide_bg' => false, 'slide_text' => 'Brand highlight C', 'slide_gray' => false ),
                ),
            ) ) ),
        ),

        array(
            'name'        => 'numbers',
            'title'       => 'Numbers',
            'description' => 'Animated counters with stats',
            'icon'        => 'chart-bar',
            'keywords'    => array( 'numbers', 'stats', 'counter' ),
            'example'     => array( 'attributes' => array( 'mode' => 'preview', 'data' => array(
                'num_title' => 'Company in numbers',
                'num_items' => array(
                    array( 'num_value' => 15,  'num_label' => 'years' ),
                    array( 'num_value' => 500, 'num_label' => 'items' ),
                    array( 'num_value' => 200, 'num_label' => 'locations' ),
                    array( 'num_value' => 3,   'num_label' => 'facilities' ),
                ),
            ) ) ),
        ),

        array(
            'name'        => 'product-cta',
            'title'       => 'Product CTA',
            'description' => 'Product promotion section',
            'icon'        => 'cart',
            'keywords'    => array( 'product', 'cta' ),
            'example'     => array( 'attributes' => array( 'mode' => 'preview', 'data' => array(
                'pcta_title'    => 'Product line',
                'pcta_subtitle' => 'subtitle',
                'pcta_text'     => 'Short promotional description of a product line.',
                'pcta_btn_text' => 'Learn more',
            ) ) ),
        ),

        array(
            'name'        => 'why-us',
            'title'       => 'Why Us',
            'description' => '"Why choose us" section',
            'icon'        => 'awards',
            'keywords'    => array( 'why', 'benefits' ),
            'example'     => array( 'attributes' => array( 'mode' => 'preview', 'data' => array(
                'wu_slides' => array(
                    array( 'wu_slide_title' => 'Why Us?', 'wu_slide_text' => 'Short benefit text for the first slide.',  'wu_slide_img_desktop' => false, 'wu_slide_img_mobile' => false ),
                    array( 'wu_slide_title' => 'Why Us?', 'wu_slide_text' => 'Short benefit text for the second slide.', 'wu_slide_img_desktop' => false, 'wu_slide_img_mobile' => false ),
                ),
            ) ) ),
        ),

        array(
            'name'        => 'about-hero',
            'title'       => 'About — Hero',
            'description' => 'Hero section of the About page',
            'icon'        => 'info',
            'keywords'    => array( 'about' ),
            'example'     => array( 'attributes' => array( 'mode' => 'preview', 'data' => array(
                'ah_subtitle'     => 'About us',
                'ah_title'        => 'Headline goes here',
                'ah_circle_small' => 'small circle text',
                'ah_circle_big'   => 'big circle text',
                'ah_locations'    => array(
                    array( 'loc_region' => 'Region A', 'loc_cities' => 'City 1, City 2, City 3' ),
                    array( 'loc_region' => 'Region B', 'loc_cities' => 'City 4, City 5, City 6' ),
                ),
            ) ) ),
        ),

        array(
            'name'        => 'quality',
            'title'       => 'Quality',
            'description' => 'Product quality section',
            'icon'        => 'star-filled',
            'keywords'    => array( 'quality' ),
            'example'     => array( 'attributes' => array( 'mode' => 'preview', 'data' => array(
                'q_title'          => 'Quality first',
                'q_intro'          => 'Short introductory text about quality standards.',
                'q_features_title' => 'Our standards',
                'q_features'       => array(
                    array( 'feat_title' => 'Feature A', 'feat_text' => 'Short description of feature A.' ),
                    array( 'feat_title' => 'Feature B', 'feat_text' => 'Short description of feature B.' ),
                    array( 'feat_title' => 'Feature C', 'feat_text' => 'Short description of feature C.' ),
                ),
                'q_badges'         => array(
                    array( 'badge_text' => 'Badge one'   ),
                    array( 'badge_text' => 'Badge two'   ),
                    array( 'badge_text' => 'Badge three' ),
                ),
                'q_shop_title'    => 'Find us in stores',
                'q_shop_btn_text' => 'Store locator',
            ) ) ),
        ),

        array(
            'name'        => 'products-grid',
            'title'       => 'Products grid',
            'description' => 'Dynamic products grid from CPT',
            'icon'        => 'grid-view',
            'keywords'    => array( 'products', 'grid' ),
            'example'     => array( 'attributes' => array( 'mode' => 'preview', 'data' => array(
                'pg_title'    => 'Products',
                'pg_per_page' => 9,
                'pg_btn_text' => 'Load more',
            ) ) ),
        ),

        array(
            'name'        => 'popular-products',
            'title'       => 'Popular products',
            'description' => '3 featured products with flip cards',
            'icon'        => 'heart',
            'keywords'    => array( 'popular', 'products' ),
            'example'     => array( 'attributes' => array( 'mode' => 'preview', 'data' => array(
                'pp_title'    => 'Popular products',
                'pp_btn_text' => 'See all',
            ) ) ),
        ),

        array(
            'name'        => 'vacancies-hero',
            'title'       => 'Vacancies — Hero',
            'description' => 'Hero section of the Careers page',
            'icon'        => 'businessman',
            'keywords'    => array( 'vacancies', 'jobs', 'careers' ),
            'example'     => array( 'attributes' => array( 'mode' => 'preview', 'data' => array(
                'vh_label'    => 'Careers',
                'vh_title'    => 'Join our team',
                'vh_text'     => 'Short introductory text about open positions.',
                'vh_benefits' => array(
                    array( 'ben_title' => 'Benefit A', 'ben_text' => 'Short description of benefit A' ),
                    array( 'ben_title' => 'Benefit B', 'ben_text' => 'Short description of benefit B' ),
                    array( 'ben_title' => 'Benefit C', 'ben_text' => 'Short description of benefit C' ),
                    array( 'ben_title' => 'Benefit D', 'ben_text' => 'Short description of benefit D' ),
                ),
                'vh_btn_text' => 'See vacancies',
            ) ) ),
        ),

        array(
            'name'        => 'cooperation',
            'title'       => 'Cooperation',
            'description' => 'Partnership directions and contacts',
            'icon'        => 'networking',
            'keywords'    => array( 'cooperation', 'partnership' ),
            'example'     => array( 'attributes' => array( 'mode' => 'preview', 'data' => array(
                'coop_title'         => 'Cooperation',
                'coop_intro'         => 'Short introductory text about partnership opportunities.',
                'coop_directions'    => array(
                    array( 'dir_title' => 'Direction A', 'dir_text' => 'Short description of direction A.', 'dir_btn' => 'Apply', 'dir_url' => '' ),
                    array( 'dir_title' => 'Direction B', 'dir_text' => 'Short description of direction B.', 'dir_btn' => 'Apply', 'dir_url' => '' ),
                    array( 'dir_title' => 'Direction C', 'dir_text' => 'Short description of direction C.', 'dir_btn' => 'Apply', 'dir_url' => '' ),
                ),
                'coop_form_title'    => 'Get in touch',
                'coop_form_subtitle' => 'Fill in the form and we will reach out.',
                'coop_contacts'      => array(
                    array( 'cont_title' => 'Contact A', 'cont_phones' => array(
                        array( 'phone_num' => '000 000 00 00', 'phone_name' => 'Contact person' ),
                    ) ),
                    array( 'cont_title' => 'Contact B', 'cont_phones' => array(
                        array( 'phone_num' => '000 000 00 00', 'phone_name' => 'Region A' ),
                        array( 'phone_num' => '000 000 00 00', 'phone_name' => 'Region B' ),
                    ) ),
                ),
            ) ) ),
        ),

        array(
            'name'        => 'stores-map',
            'title'       => 'Stores map',
            'description' => 'Interactive map with store addresses',
            'icon'        => 'location',
            'keywords'    => array( 'map', 'stores' ),
            'example'     => array( 'attributes' => array( 'mode' => 'preview', 'data' => array(
                'sm_title'     => 'Our stores',
                'sm_map_embed' => '',
            ) ) ),
        ),

    );

    foreach ( $blocks as $block ) {
        $template_file = get_template_directory() . '/blocks/' . $block['name'] . '.php';
        if ( ! file_exists( $template_file ) ) continue;

        $args = array(
            'name'            => $block['name'],
            'title'           => $block['title'],
            'description'     => $block['description'],
            'render_template' => 'blocks/' . $block['name'] . '.php',
            'category'        => 'harvest-poultry',
            'icon'            => $block['icon'],
            'keywords'        => $block['keywords'],
            'mode'            => 'preview',
            'supports'        => array(
                'align'  => false,
                'anchor' => true,
            ),
        );

        if ( isset( $block['example'] ) ) {
            $args['example'] = $block['example'];
        }

        acf_register_block_type( $args );
    }
}
add_action( 'acf/init', 'harvest_poultry_register_acf_blocks' );

// ===================================
// Theme styles in the editor
// ===================================
function harvest_poultry_editor_assets() {
    wp_enqueue_style(
        'harvest-poultry-editor',
        get_template_directory_uri() . '/assets/css/main.css',
        array(),
        _S_VERSION
    );
}
add_action( 'enqueue_block_editor_assets', 'harvest_poultry_editor_assets' );
