<?php
/**
 * harvest-poultry functions and definitions
 *
 * @package Harvest_Poultry
 */

if ( ! defined( '_S_VERSION' ) ) {
    define( '_S_VERSION', '1.0.0' );
}

// ===================================
// Налаштування теми
// ===================================
function harvest_poultry_setup() {
    load_theme_textdomain( 'harvest-poultry', get_template_directory() . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array(
        'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script',
    ) );
    add_theme_support( 'custom-logo', array(
        'height'      => 250,
        'width'       => 250,
        'flex-width'  => true,
        'flex-height' => true,
    ) );

    register_nav_menus( array(
        'menu-1'      => esc_html__( 'Головне меню', 'harvest-poultry' ),
        'footer-menu' => esc_html__( 'Меню в футері', 'harvest-poultry' ),
    ) );
}
add_action( 'after_setup_theme', 'harvest_poultry_setup' );

// ===================================
// Стилі
// ===================================
function harvest_poultry_front_styles() {
    wp_enqueue_style( 'swiper-css', get_template_directory_uri() . '/assets/css/swiper-bundle.min.css', array(), '12.0' );
    wp_enqueue_style( 'harvest-poultry-front-styles', get_template_directory_uri() . '/assets/css/bundle.css', array(), _S_VERSION );
}
add_action( 'wp_enqueue_scripts', 'harvest_poultry_front_styles' );

// Swiper CSS — async (не потрібен для першого екрану)
add_filter( 'style_loader_tag', function( $tag, $handle ) {
    if ( $handle === 'swiper-css' ) {
        $tag = str_replace( "rel='stylesheet'", "rel='preload' as='style' onload=\"this.onload=null;this.rel='stylesheet'\"", $tag );
        $tag .= '<noscript>' . str_replace( "rel='preload' as='style' onload=\"this.onload=null;this.rel='stylesheet'\"", "rel='stylesheet'", $tag ) . '</noscript>';
    }
    return $tag;
}, 10, 2 );

// ===================================
// Скрипти
// ===================================
function harvest_poultry_front_scripts() {
    wp_enqueue_script( 'gsap', get_template_directory_uri() . '/assets/js/gsap.min.js', array(), '3.0', true );
    wp_enqueue_script( 'gsap-scrolltrigger', get_template_directory_uri() . '/assets/js/ScrollTrigger.min.js', array( 'gsap' ), '3.0', true );
    wp_enqueue_script( 'swiper', get_template_directory_uri() . '/assets/js/swiper-bundle.min.js', array(), '12.0', true );
    wp_enqueue_script( 'harvest-poultry-front-script', get_template_directory_uri() . '/assets/js/script.js', array( 'gsap', 'gsap-scrolltrigger', 'swiper' ), _S_VERSION, true );
    $localize = array(
        'url'         => admin_url( 'admin-ajax.php' ),
        'nonce'       => wp_create_nonce( 'harvest_poultry_products' ),
        'news_nonce'  => wp_create_nonce( 'harvest_poultry_news' ),
    );
    if ( function_exists( 'pll_current_language' ) ) {
        $localize['lang'] = pll_current_language();
    }
    wp_localize_script( 'harvest-poultry-front-script', 'harvestPoultryAjax', $localize );
}
add_action( 'wp_enqueue_scripts', 'harvest_poultry_front_scripts' );

// ===================================
// Defer для скриптів
// ===================================
add_filter( 'script_loader_tag', function( $tag, $handle, $src ) {
    $defer = array( 'gsap', 'gsap-scrolltrigger', 'swiper', 'harvest-poultry-front-script' );
    if ( in_array( $handle, $defer, true ) ) {
        return '<script src="' . esc_url( $src ) . '" defer></script>' . "\n";
    }
    return $tag;
}, 10, 3 );

// ===================================
// Перехват hash до нативного скролла (раньше defer-скриптов)
// ===================================
add_action( 'wp_head', function() {
    echo '<script>window.__savedHash=location.hash;if(location.hash)history.replaceState(null,"",location.pathname+location.search);</script>' . "\n";
}, 1 );

// ===================================
// Preload шрифтів та LCP зображення
// ===================================
add_action( 'wp_head', function() {
    $dir = get_template_directory_uri() . '/assets/fonts/';
    $fonts = array(
        'NAMU-1750.woff2',
        'CeraPro-Light.woff2',
        'CeraPro-Medium.woff2',
        'CeraPro-Bold.woff2',
    );
    foreach ( $fonts as $font ) {
        echo '<link rel="preload" href="' . esc_url( $dir . $font ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
    }

    // Preload hero image на головній сторінці
    if ( is_front_page() ) {
        $image   = get_field( 'hero_image', get_the_ID() );
        $src     = $image ? $image['url'] : get_template_directory_uri() . '/assets/images/hero.png';
        // WebP Express URL pattern: /wp-content/ → /wp-content/webp-express/webp-images/ + .webp
        $content = content_url();
        $webp    = str_replace( $content, $content . '/webp-express/webp-images', $src ) . '.webp';
        echo '<link rel="preload" href="' . esc_url( $webp ) . '" as="image" fetchpriority="high" type="image/webp">' . "\n";
    }
}, 1 );

// ===================================
// ACF Local JSON
// ===================================
add_filter( 'acf/settings/save_json', function() {
    return get_template_directory() . '/acf-json';
} );
add_filter( 'acf/settings/load_json', function( $paths ) {
    $paths[] = get_template_directory() . '/acf-json';
    return $paths;
} );

// ===================================
// ACF Options Page
// ===================================
if ( function_exists( 'acf_add_options_page' ) ) {
    acf_add_options_page( array(
        'page_title' => 'Налаштування сайту',
        'menu_title' => 'Налаштування сайту',
        'menu_slug'  => 'harvest-poultry-settings',
        'capability' => 'edit_posts',
        'icon_url'   => 'dashicons-admin-settings',
        'position'   => 2,
    ) );
}

// ===================================
// Polylang: реєстрація рядків для перекладу
// ===================================
add_action( 'init', function() {
    if ( ! function_exists( 'pll_register_string' ) ) return;

    pll_register_string( 'nutrition_title', get_field( 'prod_card_nutrition_title', 'option' ) ?: 'Харчова цінність на 100гр', 'Harvest Poultry Theme' );
    pll_register_string( 'details_btn', get_field( 'prod_card_details_btn', 'option' ) ?: 'Деталі', 'Harvest Poultry Theme' );
    pll_register_string( 'back_btn', get_field( 'prod_card_back_btn', 'option' ) ?: 'Назад', 'Harvest Poultry Theme' );
    pll_register_string( 'footer_rights', get_field( 'footer_rights', 'option' ) ?: 'Всі права захищені', 'Harvest Poultry Theme' );
    pll_register_string( 'proteins', 'Білки', 'Harvest Poultry Theme' );
    pll_register_string( 'fats', 'Жири', 'Harvest Poultry Theme' );
    pll_register_string( 'carbs', 'Вуглеводи', 'Harvest Poultry Theme' );
    pll_register_string( 'kcal', 'кКал', 'Harvest Poultry Theme' );
    pll_register_string( 'show_more', 'Показати більше', 'Harvest Poultry Theme' );
    pll_register_string( 'all_stores', 'Всі магазини', 'Harvest Poultry Theme' );
    pll_register_string( 'map_btn', 'Мапа', 'Harvest Poultry Theme' );
    pll_register_string( 'stores_empty', 'Адреси магазинів незабаром', 'Harvest Poultry Theme' );
    pll_register_string( 'other_region', 'Інше', 'Harvest Poultry Theme' );
    pll_register_string( 'all_products', 'Вся продукція', 'Harvest Poultry Theme' );
    pll_register_string( 'submit_btn', 'Подати заявку', 'Harvest Poultry Theme' );
    pll_register_string( 'more_articles', 'Більше статей', 'Harvest Poultry Theme' );
} );

// ===================================
// Хелпери
// ===================================
function harvest_poultry_heading( $text, $tag = 'h2', $class = '' ) {
    $allowed = array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div' );
    $tag     = in_array( $tag, $allowed, true ) ? $tag : 'h2';
    $attr    = $class ? ' class="' . esc_attr( $class ) . '"' : '';
    echo '<' . $tag . $attr . '>' . esc_html( $text ) . '</' . $tag . '>';
}

function harvest_poultry_asset( $path ) {
    return get_template_directory_uri() . '/assets/images/' . $path;
}

function harvest_poultry_get_product_card_labels() {
    $labels = array(
        'nutrition_title' => get_field( 'prod_card_nutrition_title', 'option' ) ?: 'Харчова цінність на 100гр',
        'details_btn'     => get_field( 'prod_card_details_btn', 'option' )     ?: 'Деталі',
        'back_btn'        => get_field( 'prod_card_back_btn', 'option' )        ?: 'Назад',
    );
    if ( function_exists( 'pll__' ) ) {
        $labels['nutrition_title'] = pll__( $labels['nutrition_title'] );
        $labels['details_btn']     = pll__( $labels['details_btn'] );
        $labels['back_btn']        = pll__( $labels['back_btn'] );
    }
    return $labels;
}

function harvest_poultry_fallback_menu() {
    echo '<ul class="menu">';
    echo '<li class="menu-item"><a href="' . esc_url( home_url( '/produktsiya/' ) ) . '">Продукція</a></li>';
    echo '<li class="menu-item"><a href="' . esc_url( home_url( '/pro-nas/' ) ) . '">Про нас</a></li>';
    echo '<li class="menu-item"><a href="' . esc_url( home_url( '/spivpratsya/' ) ) . '">Співпраця</a></li>';
    echo '<li class="menu-item"><a href="' . esc_url( home_url( '/vakansii/' ) ) . '">Вакансії</a></li>';
    echo '<li class="menu-item"><a href="' . esc_url( home_url( '/mahazyny/' ) ) . '">Магазини</a></li>';
    echo '</ul>';
}

function harvest_poultry_fallback_footer_menu() {
    echo '<ul class="footer_navigate">';
    echo '<li><a href="' . esc_url( home_url( '/produktsiya/' ) ) . '">Продукція</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/pro-nas/' ) ) . '">Про нас</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/spivpratsya/' ) ) . '">Співпраця</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/vakansii/' ) ) . '">Вакансії</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/mahazyny/' ) ) . '">Магазини</a></li>';
    echo '</ul>';
}

// Дозволити завантаження SVG
function harvest_poultry_allow_svg( $mimes ) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter( 'upload_mimes', 'harvest_poultry_allow_svg' );

// Вивести SVG інлайн за ID вкладення
function harvest_poultry_inline_svg( $attachment_id ) {
    $path = get_attached_file( $attachment_id );
    if ( $path && file_exists( $path ) && pathinfo( $path, PATHINFO_EXTENSION ) === 'svg' ) {
        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        echo file_get_contents( $path );
    }
}

// ===================================
// AJAX: догрузка продукції
// ===================================
function harvest_poultry_load_more_products() {
    check_ajax_referer( 'harvest_poultry_products', 'nonce' );

    $page     = isset( $_POST['page'] )     ? max( 1, intval( $_POST['page'] ) )     : 1;
    $per_page = isset( $_POST['per_page'] ) ? max( 1, intval( $_POST['per_page'] ) ) : 9;
    $category = isset( $_POST['category'] ) ? sanitize_text_field( $_POST['category'] ) : 'all';

    $lang        = ! empty( $_POST['lang'] ) ? sanitize_text_field( $_POST['lang'] ) : '';
    $ordered_ids = array();

    $args = array(
        'post_type'      => 'product',
        'posts_per_page' => $per_page,
        'paged'          => $page,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order title',
        'order'          => 'ASC',
    );

    if ( $lang && function_exists( 'pll_current_language' ) ) {
        $args['lang'] = $lang;
    }

    if ( $category && 'all' !== $category ) {
        $args['tax_query'] = array( array(
            'taxonomy' => 'product_cat',
            'field'    => 'slug',
            'terms'    => $category,
        ) );
    } elseif ( ! empty( $_POST['cat_order'] ) ) {
        $term_ids = array_map( 'intval', explode( ',', sanitize_text_field( $_POST['cat_order'] ) ) );

        if ( $lang && function_exists( 'pll_get_term' ) ) {
            $term_ids = array_filter( array_map( function ( $tid ) {
                $tr = pll_get_term( $tid );
                return $tr ? $tr : $tid;
            }, $term_ids ) );
        }

        $ordered_ids = array();
        foreach ( $term_ids as $tid ) {
            $cat_posts = get_posts( array(
                'post_type'      => 'product',
                'posts_per_page' => -1,
                'post_status'    => 'publish',
                'orderby'        => 'menu_order title',
                'order'          => 'ASC',
                'tax_query'      => array( array(
                    'taxonomy' => 'product_cat',
                    'field'    => 'term_id',
                    'terms'    => $tid,
                ) ),
                'fields'         => 'ids',
                'lang'           => $lang ?: '',
            ) );
            $ordered_ids = array_merge( $ordered_ids, $cat_posts );
        }
        $ordered_ids = array_unique( $ordered_ids );

        if ( $ordered_ids ) {
            $offset = ( $page - 1 ) * $per_page;
            $page_ids = array_slice( $ordered_ids, $offset, $per_page );

            if ( $page_ids ) {
                $args = array(
                    'post_type'      => 'product',
                    'posts_per_page' => $per_page,
                    'post__in'       => $page_ids,
                    'orderby'        => 'post__in',
                    'post_status'    => 'publish',
                );
            }
        }
    }

    $query = new WP_Query( $args );
    $html   = '';
    $labels = harvest_poultry_get_product_card_labels();

    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            ob_start();
            get_template_part( 'template-parts/product-card', null, array_merge( $labels, array(
                'post_id' => get_the_ID(),
            ) ) );
            $html .= ob_get_clean();
        }
        wp_reset_postdata();
    }

    $has_more = ! empty( $ordered_ids )
        ? ( $page * $per_page ) < count( $ordered_ids )
        : $page < $query->max_num_pages;

    wp_send_json_success( array(
        'html'     => $html,
        'has_more' => $has_more,
    ) );
}
add_action( 'wp_ajax_load_more_products',        'harvest_poultry_load_more_products' );
add_action( 'wp_ajax_nopriv_load_more_products', 'harvest_poultry_load_more_products' );

// ===================================
// AJAX: завантажити більше новин
// ===================================
function harvest_poultry_load_more_news() {
    check_ajax_referer( 'harvest_poultry_news', 'nonce' );
    $page  = isset( $_POST['page'] ) ? max( 1, intval( $_POST['page'] ) ) : 2;

    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => (int) get_option( 'posts_per_page', 9 ),
        'paged'          => $page,
        'post_status'    => 'publish',
    );

    if ( ! empty( $_POST['lang'] ) && function_exists( 'pll_current_language' ) ) {
        $args['lang'] = sanitize_text_field( $_POST['lang'] );
    }

    $query = new WP_Query( $args );

    $html = '';

    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            ob_start();
            get_template_part( 'template-parts/news-item' );
            $html .= ob_get_clean();
        }
        wp_reset_postdata();
    }

    wp_send_json_success( array(
        'html'     => $html,
        'has_more' => $page < $query->max_num_pages,
    ) );
}
add_action( 'wp_ajax_load_more_news',        'harvest_poultry_load_more_news' );
add_action( 'wp_ajax_nopriv_load_more_news', 'harvest_poultry_load_more_news' );

// ===================================
// ACF: динамічні choices для порядку категорій
// ===================================
add_filter( 'acf/load_field/key=field_pg_cat_order', function ( $field ) {
    $terms = get_terms( array(
        'taxonomy'   => 'product_cat',
        'hide_empty' => false,
    ) );

    $field['choices'] = array();
    if ( ! is_wp_error( $terms ) ) {
        foreach ( $terms as $term ) {
            $field['choices'][ $term->term_id ] = $term->name;
        }
    }

    return $field;
} );

// ===================================
// Підключення модулів
// ===================================
require get_template_directory() . '/inc/cpt.php';
require get_template_directory() . '/inc/blocks.php';
