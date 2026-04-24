<?php
/**
 * Custom Post Types
 * @package Harvest_Poultry
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ===================================
// CPT: Продукти
// ===================================
function harvest_poultry_register_cpt_product() {
    register_post_type( 'product', array(
        'labels' => array(
            'name'               => 'Продукти',
            'singular_name'      => 'Продукт',
            'add_new'            => 'Додати продукт',
            'add_new_item'       => 'Новий продукт',
            'edit_item'          => 'Редагувати продукт',
            'view_item'          => 'Переглянути продукт',
            'search_items'       => 'Пошук продуктів',
            'not_found'          => 'Продуктів не знайдено',
            'menu_name'          => 'Продукти',
        ),
        'public'              => true,
        'publicly_queryable'  => false,
        'show_in_rest'        => true,
        'menu_icon'           => 'dashicons-food',
        'menu_position'       => 5,
        'supports'            => array( 'title', 'thumbnail' ),
        'has_archive'         => false,
        'rewrite'             => false,
    ) );
}
add_action( 'init', 'harvest_poultry_register_cpt_product' );

// Таксономія: Категорія продукту
function harvest_poultry_register_product_category() {
    register_taxonomy( 'product_cat', 'product', array(
        'labels' => array(
            'name'          => 'Категорії продуктів',
            'singular_name' => 'Категорія',
            'add_new_item'  => 'Нова категорія',
            'edit_item'     => 'Редагувати категорію',
        ),
        'public'       => true,
        'show_in_rest' => true,
        'hierarchical' => true,
        'rewrite'      => array( 'slug' => 'product-cat' ),
    ) );
}
add_action( 'init', 'harvest_poultry_register_product_category' );

// ===================================
// CPT: Магазини
// ===================================
function harvest_poultry_register_cpt_store() {
    register_post_type( 'store', array(
        'labels' => array(
            'name'          => 'Магазини',
            'singular_name' => 'Магазин',
            'add_new'       => 'Додати магазин',
            'add_new_item'  => 'Новий магазин',
            'edit_item'     => 'Редагувати магазин',
            'not_found'     => 'Магазинів не знайдено',
            'menu_name'     => 'Магазини',
        ),
        'public'              => true,
        'publicly_queryable'  => false,
        'show_ui'             => true,
        'show_in_rest'        => true,
        'menu_icon'           => 'dashicons-location-alt',
        'menu_position'       => 7,
        'supports'            => array( 'title' ),
        'has_archive'         => false,
    ) );
}
add_action( 'init', 'harvest_poultry_register_cpt_store' );

// Таксономія: Область магазину
function harvest_poultry_register_store_region() {
    register_taxonomy( 'store_region', 'store', array(
        'labels' => array(
            'name'          => 'Області',
            'singular_name' => 'Область',
            'add_new_item'  => 'Нова область',
            'edit_item'     => 'Редагувати область',
            'view_item'     => 'Переглянути область',
            'not_found'     => 'Областей не знайдено',
            'menu_name'     => 'Області',
        ),
        'public'       => true,
        'publicly_queryable' => false,
        'show_ui'      => true,
        'show_in_rest' => true,
        'hierarchical' => false,
        'rewrite'      => false,
    ) );
}
add_action( 'init', 'harvest_poultry_register_store_region' );
