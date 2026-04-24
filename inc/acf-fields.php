<?php
/**
 * ACF Field Groups — registered via PHP
 * @package Harvest_Poultry
 */

if ( ! defined( 'ABSPATH' ) ) exit;
if ( ! function_exists( 'acf_add_local_field_group' ) ) return;

// ===================================
// Блок: Hero
// ===================================
acf_add_local_field_group( array(
    'key'    => 'group_hero',
    'title'  => 'Hero секція',
    'fields' => array(
        array(
            'key'   => 'field_hero_title',
            'label' => 'Заголовок',
            'name'  => 'hero_title',
            'type'  => 'text',
            'default_value' => '',
        ),
        array(
            'key'   => 'field_hero_subtitle',
            'label' => 'Підзаголовок',
            'name'  => 'hero_subtitle',
            'type'  => 'text',
            'default_value' => '',
        ),
        array(
            'key'   => 'field_hero_btn_text',
            'label' => 'Текст кнопки',
            'name'  => 'hero_btn_text',
            'type'  => 'text',
            'default_value' => '',
        ),
        array(
            'key'   => 'field_hero_btn_url',
            'label'     => 'Посилання кнопки',
            'name'      => 'hero_btn_url',
            'type'      => 'page_link',
            'post_type' => array( 'page' ),
            'allow_null' => 1,
        ),
        array(
            'key'   => 'field_hero_image',
            'label' => 'Зображення',
            'name'  => 'hero_image',
            'type'  => 'image',
            'return_format' => 'array',
            'preview_size'  => 'medium',
        ),
    ),
    'location' => array( array( array(
        'param'    => 'block',
        'operator' => '==',
        'value'    => 'acf/hero',
    ) ) ),
) );

// ===================================
// Блок: Brand Slider
// ===================================
acf_add_local_field_group( array(
    'key'    => 'group_brand_slider',
    'title'  => 'Бренд слайдер',
    'fields' => array(
        array(
            'key'   => 'field_bs_title',
            'label' => 'Заголовок',
            'name'  => 'bs_title',
            'type'  => 'text',
            'default_value' => '',
        ),
        array(
            'key'   => 'field_bs_slides',
            'label' => 'Слайди',
            'name'  => 'bs_slides',
            'type'  => 'repeater',
            'min'   => 1,
            'layout' => 'block',
            'button_label' => 'Додати слайд',
            'sub_fields' => array(
                array(
                    'key'   => 'field_bs_slide_icon',
                    'label' => 'Іконка',
                    'name'  => 'slide_icon',
                    'type'  => 'image',
                    'return_format' => 'array',
                    'preview_size'  => 'thumbnail',
                ),
                array(
                    'key'   => 'field_bs_slide_bg',
                    'label' => 'Фонове зображення',
                    'name'  => 'slide_bg',
                    'type'  => 'image',
                    'return_format' => 'array',
                    'preview_size'  => 'thumbnail',
                ),
                array(
                    'key'   => 'field_bs_slide_text',
                    'label' => 'Текст',
                    'name'  => 'slide_text',
                    'type'  => 'text',
                ),
                array(
                    'key'   => 'field_bs_slide_gray',
                    'label' => 'Сірий фон',
                    'name'  => 'slide_gray',
                    'type'  => 'true_false',
                    'default_value' => 0,
                ),
            ),
        ),
    ),
    'location' => array( array( array(
        'param'    => 'block',
        'operator' => '==',
        'value'    => 'acf/brand-slider',
    ) ) ),
) );

// ===================================
// Блок: Numbers (лічильники)
// ===================================
acf_add_local_field_group( array(
    'key'    => 'group_numbers',
    'title'  => 'Цифри компанії',
    'fields' => array(
        array(
            'key'   => 'field_num_title',
            'label' => 'Заголовок',
            'name'  => 'num_title',
            'type'  => 'text',
            'default_value' => '',
        ),
        array(
            'key'   => 'field_num_items',
            'label' => 'Лічильники',
            'name'  => 'num_items',
            'type'  => 'repeater',
            'min'   => 1,
            'max'   => 6,
            'layout' => 'table',
            'button_label' => 'Додати лічильник',
            'sub_fields' => array(
                array(
                    'key'   => 'field_num_value',
                    'label' => 'Число',
                    'name'  => 'num_value',
                    'type'  => 'number',
                ),
                array(
                    'key'   => 'field_num_label',
                    'label' => 'Підпис',
                    'name'  => 'num_label',
                    'type'  => 'text',
                ),
            ),
        ),
    ),
    'location' => array( array( array(
        'param'    => 'block',
        'operator' => '==',
        'value'    => 'acf/numbers',
    ) ) ),
) );

// ===================================
// Блок: Product CTA
// ===================================
acf_add_local_field_group( array(
    'key'    => 'group_product_cta',
    'title'  => 'Product CTA',
    'fields' => array(
        array(
            'key'   => 'field_pcta_logo',
            'label' => 'Логотип (золотий)',
            'name'  => 'pcta_logo',
            'type'  => 'image',
            'return_format' => 'array',
        ),
        array(
            'key'   => 'field_pcta_title',
            'label' => 'Заголовок',
            'name'  => 'pcta_title',
            'type'  => 'text',
            'default_value' => '',
        ),
        array(
            'key'   => 'field_pcta_subtitle',
            'label' => 'Підзаголовок (мобайл)',
            'name'  => 'pcta_subtitle',
            'type'  => 'text',
            'default_value' => '',
        ),
        array(
            'key'   => 'field_pcta_text',
            'label' => 'Текст',
            'name'  => 'pcta_text',
            'type'  => 'textarea',
            'rows'  => 3,
        ),
        array(
            'key'   => 'field_pcta_btn_text',
            'label' => 'Текст кнопки',
            'name'  => 'pcta_btn_text',
            'type'  => 'text',
            'default_value' => '',
        ),
        array(
            'key'   => 'field_pcta_btn_url',
            'label'     => 'Посилання кнопки',
            'name'      => 'pcta_btn_url',
            'type'      => 'page_link',
            'post_type' => array( 'page' ),
            'allow_null' => 1,
        ),
        array(
            'key'   => 'field_pcta_image',
            'label' => 'Зображення (право)',
            'name'  => 'pcta_image',
            'type'  => 'image',
            'return_format' => 'array',
        ),
    ),
    'location' => array( array( array(
        'param'    => 'block',
        'operator' => '==',
        'value'    => 'acf/product-cta',
    ) ) ),
) );

// ===================================
// Блок: Why Us
// ===================================
acf_add_local_field_group( array(
    'key'    => 'group_why_us',
    'title'  => 'Чому Ми',
    'fields' => array(
        array(
            'key'          => 'field_wu_slides',
            'label'        => 'Слайди',
            'name'         => 'wu_slides',
            'type'         => 'repeater',
            'min'          => 1,
            'layout'       => 'block',
            'button_label' => 'Додати слайд',
            'sub_fields'   => array(
                array(
                    'key'           => 'field_wu_slide_title',
                    'label'         => 'Заголовок',
                    'name'          => 'wu_slide_title',
                    'type'          => 'text',
                    'default_value' => '',
                ),
                array(
                    'key'   => 'field_wu_slide_text',
                    'label' => 'Текст',
                    'name'  => 'wu_slide_text',
                    'type'  => 'textarea',
                    'rows'  => 3,
                ),
                array(
                    'key'           => 'field_wu_slide_img_desktop',
                    'label'         => 'Зображення (десктоп)',
                    'name'          => 'wu_slide_img_desktop',
                    'type'          => 'image',
                    'return_format' => 'array',
                ),
                array(
                    'key'           => 'field_wu_slide_img_mobile',
                    'label'         => 'Зображення (мобайл)',
                    'name'          => 'wu_slide_img_mobile',
                    'type'          => 'image',
                    'return_format' => 'array',
                ),
            ),
        ),
    ),
    'location' => array( array( array(
        'param'    => 'block',
        'operator' => '==',
        'value'    => 'acf/why-us',
    ) ) ),
) );

// ===================================
// Блок: About Hero
// ===================================
acf_add_local_field_group( array(
    'key'    => 'group_about_hero',
    'title'  => 'Про нас — Hero',
    'fields' => array(
        array(
            'key'   => 'field_ah_subtitle',
            'label' => 'Мітка (sub_title)',
            'name'  => 'ah_subtitle',
            'type'  => 'text',
            'default_value' => '',
        ),
        array(
            'key'   => 'field_ah_title',
            'label' => 'Заголовок',
            'name'  => 'ah_title',
            'type'  => 'text',
            'default_value' => '',
        ),
        array(
            'key'   => 'field_ah_circle_small',
            'label' => 'Малий круг (текст)',
            'name'  => 'ah_circle_small',
            'type'  => 'text',
            'default_value' => '',
        ),
        array(
            'key'   => 'field_ah_circle_big',
            'label' => 'Великий круг (текст)',
            'name'  => 'ah_circle_big',
            'type'  => 'text',
            'default_value' => '',
        ),
        array(
            'key'    => 'field_ah_locations',
            'label'  => 'Локації',
            'name'   => 'ah_locations',
            'type'   => 'repeater',
            'layout' => 'table',
            'button_label' => 'Додати локацію',
            'sub_fields' => array(
                array(
                    'key'   => 'field_ah_loc_region',
                    'label' => 'Область',
                    'name'  => 'loc_region',
                    'type'  => 'text',
                ),
                array(
                    'key'   => 'field_ah_loc_cities',
                    'label' => 'Міста',
                    'name'  => 'loc_cities',
                    'type'  => 'text',
                ),
            ),
        ),
    ),
    'location' => array( array( array(
        'param'    => 'block',
        'operator' => '==',
        'value'    => 'acf/about-hero',
    ) ) ),
) );

// ===================================
// Блок: Quality
// ===================================
acf_add_local_field_group( array(
    'key'    => 'group_quality',
    'title'  => 'Якість',
    'fields' => array(
        array(
            'key'   => 'field_q_fly_image',
            'label' => 'Декоративне зображення',
            'name'  => 'q_fly_image',
            'type'  => 'image',
            'return_format' => 'array',
        ),
        array(
            'key'   => 'field_q_title',
            'label' => 'Заголовок',
            'name'  => 'q_title',
            'type'  => 'text',
        ),
        array(
            'key'   => 'field_q_intro',
            'label' => 'Вступний текст',
            'name'  => 'q_intro',
            'type'  => 'textarea',
            'rows'  => 3,
        ),
        array(
            'key'   => 'field_q_features_title',
            'label' => 'Підзаголовок особливостей',
            'name'  => 'q_features_title',
            'type'  => 'text',
        ),
        array(
            'key'    => 'field_q_features',
            'label'  => 'Особливості (3 пункти)',
            'name'   => 'q_features',
            'type'   => 'repeater',
            'max'    => 3,
            'layout' => 'block',
            'button_label' => 'Додати особливість',
            'sub_fields' => array(
                array(
                    'key'   => 'field_q_feat_title',
                    'label' => 'Назва',
                    'name'  => 'feat_title',
                    'type'  => 'text',
                ),
                array(
                    'key'   => 'field_q_feat_text',
                    'label' => 'Текст',
                    'name'  => 'feat_text',
                    'type'  => 'textarea',
                    'rows'  => 3,
                ),
            ),
        ),
        array(
            'key'   => 'field_q_photo',
            'label' => 'Фото курки',
            'name'  => 'q_photo',
            'type'  => 'image',
            'return_format' => 'array',
        ),
        array(
            'key'    => 'field_q_badges',
            'label'  => 'Бейджі (3 пункти)',
            'name'   => 'q_badges',
            'type'   => 'repeater',
            'max'    => 3,
            'layout' => 'table',
            'button_label' => 'Додати бейдж',
            'sub_fields' => array(
                array(
                    'key'   => 'field_q_badge_text',
                    'label' => 'Текст',
                    'name'  => 'badge_text',
                    'type'  => 'text',
                ),
            ),
        ),
        array(
            'key'   => 'field_q_shop_title',
            'label' => 'Заголовок заклику',
            'name'  => 'q_shop_title',
            'type'  => 'text',
        ),
        array(
            'key'   => 'field_q_shop_btn_text',
            'label' => 'Текст кнопки',
            'name'  => 'q_shop_btn_text',
            'type'  => 'text',
        ),
        array(
            'key'   => 'field_q_shop_btn_url',
            'label'     => 'Посилання кнопки',
            'name'      => 'q_shop_btn_url',
            'type'      => 'page_link',
            'post_type' => array( 'page' ),
            'allow_null' => 1,
        ),
    ),
    'location' => array( array( array(
        'param'    => 'block',
        'operator' => '==',
        'value'    => 'acf/quality',
    ) ) ),
) );

// ===================================
// Блок: Vacancies Hero
// ===================================
acf_add_local_field_group( array(
    'key'    => 'group_vacancies_hero',
    'title'  => 'Вакансії — Hero',
    'fields' => array(
        array(
            'key'   => 'field_vh_label',
            'label' => 'Мітка',
            'name'  => 'vh_label',
            'type'  => 'text',
            'default_value' => '',
        ),
        array(
            'key'   => 'field_vh_title',
            'label' => 'Заголовок',
            'name'  => 'vh_title',
            'type'  => 'text',
        ),
        array(
            'key'   => 'field_vh_text',
            'label' => 'Текст',
            'name'  => 'vh_text',
            'type'  => 'textarea',
            'rows'  => 3,
        ),
        array(
            'key'   => 'field_vh_image',
            'label' => 'Зображення',
            'name'  => 'vh_image',
            'type'  => 'image',
            'return_format' => 'array',
        ),
        array(
            'key'    => 'field_vh_benefits',
            'label'  => 'Переваги роботи',
            'name'   => 'vh_benefits',
            'type'   => 'repeater',
            'layout' => 'block',
            'button_label' => 'Додати перевагу',
            'sub_fields' => array(
                array(
                    'key'   => 'field_vh_ben_title',
                    'label' => 'Заголовок',
                    'name'  => 'ben_title',
                    'type'  => 'text',
                ),
                array(
                    'key'   => 'field_vh_ben_text',
                    'label' => 'Текст',
                    'name'  => 'ben_text',
                    'type'  => 'text',
                ),
            ),
        ),
        array(
            'key'   => 'field_vh_btn_text',
            'label' => 'Текст кнопки',
            'name'  => 'vh_btn_text',
            'type'  => 'text',
            'default_value' => '',
        ),
        array(
            'key'   => 'field_vh_btn_url',
            'label'     => 'Посилання кнопки',
            'name'      => 'vh_btn_url',
            'type'      => 'page_link',
            'post_type' => array( 'page' ),
            'allow_null' => 1,
        ),
    ),
    'location' => array( array( array(
        'param'    => 'block',
        'operator' => '==',
        'value'    => 'acf/vacancies-hero',
    ) ) ),
) );

// ===================================
// Блок: Cooperation
// ===================================
acf_add_local_field_group( array(
    'key'    => 'group_cooperation',
    'title'  => 'Співпраця',
    'fields' => array(
        array(
            'key'   => 'field_coop_title',
            'label' => 'Заголовок',
            'name'  => 'coop_title',
            'type'  => 'text',
            'default_value' => '',
        ),
        array(
            'key'   => 'field_coop_intro',
            'label' => 'Вступний текст',
            'name'  => 'coop_intro',
            'type'  => 'text',
        ),
        array(
            'key'    => 'field_coop_directions',
            'label'  => 'Напрямки',
            'name'   => 'coop_directions',
            'type'   => 'repeater',
            'layout' => 'block',
            'button_label' => 'Додати напрямок',
            'sub_fields' => array(
                array(
                    'key'   => 'field_coop_dir_title',
                    'label' => 'Назва',
                    'name'  => 'dir_title',
                    'type'  => 'text',
                ),
                array(
                    'key'   => 'field_coop_dir_text',
                    'label' => 'Текст',
                    'name'  => 'dir_text',
                    'type'  => 'textarea',
                    'rows'  => 3,
                ),
                array(
                    'key'   => 'field_coop_dir_btn',
                    'label' => 'Текст кнопки',
                    'name'  => 'dir_btn',
                    'type'  => 'text',
                    'default_value' => '',
                ),
                array(
                    'key'   => 'field_coop_dir_url',
                    'label'     => 'Посилання',
                    'name'      => 'dir_url',
                    'type'      => 'page_link',
                    'post_type' => array( 'page' ),
                    'allow_null' => 1,
                ),
            ),
        ),
        array(
            'key'   => 'field_coop_form_title',
            'label' => 'Заголовок форми',
            'name'  => 'coop_form_title',
            'type'  => 'text',
            'default_value' => '',
        ),
        array(
            'key'   => 'field_coop_form_subtitle',
            'label' => 'Підзаголовок форми',
            'name'  => 'coop_form_subtitle',
            'type'  => 'text',
            'default_value' => '',
        ),
        array(
            'key'    => 'field_coop_contacts',
            'label'  => 'Контакти',
            'name'   => 'coop_contacts',
            'type'   => 'repeater',
            'layout' => 'block',
            'button_label' => 'Додати контакт',
            'sub_fields' => array(
                array(
                    'key'   => 'field_coop_cont_title',
                    'label' => 'Відділ',
                    'name'  => 'cont_title',
                    'type'  => 'text',
                ),
                array(
                    'key'    => 'field_coop_cont_phones',
                    'label'  => 'Телефони',
                    'name'   => 'cont_phones',
                    'type'   => 'repeater',
                    'layout' => 'table',
                    'button_label' => 'Додати телефон',
                    'sub_fields' => array(
                        array(
                            'key'   => 'field_phone_num',
                            'label' => 'Номер',
                            'name'  => 'phone_num',
                            'type'  => 'text',
                        ),
                        array(
                            'key'   => 'field_phone_name',
                            'label' => 'Ім\'я / Регіон',
                            'name'  => 'phone_name',
                            'type'  => 'text',
                        ),
                    ),
                ),
            ),
        ),
    ),
    'location' => array( array( array(
        'param'    => 'block',
        'operator' => '==',
        'value'    => 'acf/cooperation',
    ) ) ),
) );

// ===================================
// Блок: Products Grid (налаштування)
// ===================================
acf_add_local_field_group( array(
    'key'    => 'group_products_grid',
    'title'  => 'Сітка продуктів',
    'fields' => array(
        array(
            'key'   => 'field_pg_title',
            'label' => 'Заголовок',
            'name'  => 'pg_title',
            'type'  => 'text',
            'default_value' => '',
        ),
        array(
            'key'   => 'field_pg_per_page',
            'label' => 'Кількість на сторінці',
            'name'  => 'pg_per_page',
            'type'  => 'number',
            'default_value' => 9,
        ),
        array(
            'key'   => 'field_pg_btn_text',
            'label' => 'Текст кнопки "Більше"',
            'name'  => 'pg_btn_text',
            'type'  => 'text',
            'default_value' => '',
        ),
        array(
            'key'          => 'field_pg_cat_order',
            'label'        => 'Порядок категорій',
            'name'         => 'pg_cat_order',
            'type'         => 'select',
            'instructions' => 'Оберіть категорії в потрібному порядку. Якщо порожньо — виводяться всі.',
            'choices'      => array(),
            'default_value' => array(),
            'allow_null'   => 1,
            'multiple'     => 1,
            'ui'           => 1,
            'ajax'         => 0,
            'return_format' => 'value',
        ),
    ),
    'location' => array( array( array(
        'param'    => 'block',
        'operator' => '==',
        'value'    => 'acf/products-grid',
    ) ) ),
) );

// ===================================
// CPT: Продукт — поля
// ===================================
acf_add_local_field_group( array(
    'key'    => 'group_cpt_product',
    'title'  => 'Дані продукту',
    'fields' => array(
        array(
            'key'           => 'field_prod_back_type',
            'label'         => 'Довільний текст замість таблиці',
            'name'          => 'prod_back_type',
            'type'          => 'true_false',
            'default_value' => 0,
            'ui'            => 1,
            'ui_on_text'    => 'Текст',
            'ui_off_text'   => 'Таблиця',
            'instructions'  => 'Увімкніть, щоб показати довільний текст замість таблиці харчової цінності',
        ),
        array(
            'key'   => 'field_prod_proteins',
            'label' => 'Білки (г/100г)',
            'name'  => 'prod_proteins',
            'type'  => 'number',
            'step'  => '0.1',
            'conditional_logic' => array( array( array(
                'field'    => 'field_prod_back_type',
                'operator' => '!=',
                'value'    => '1',
            ) ) ),
        ),
        array(
            'key'   => 'field_prod_fats',
            'label' => 'Жири (г/100г)',
            'name'  => 'prod_fats',
            'type'  => 'number',
            'step'  => '0.1',
            'conditional_logic' => array( array( array(
                'field'    => 'field_prod_back_type',
                'operator' => '!=',
                'value'    => '1',
            ) ) ),
        ),
        array(
            'key'   => 'field_prod_carbs',
            'label' => 'Вуглеводи (г/100г)',
            'name'  => 'prod_carbs',
            'type'  => 'number',
            'step'  => '0.1',
            'conditional_logic' => array( array( array(
                'field'    => 'field_prod_back_type',
                'operator' => '!=',
                'value'    => '1',
            ) ) ),
        ),
        array(
            'key'   => 'field_prod_kcal',
            'label' => 'кКал',
            'name'  => 'prod_kcal',
            'type'  => 'number',
            'conditional_logic' => array( array( array(
                'field'    => 'field_prod_back_type',
                'operator' => '!=',
                'value'    => '1',
            ) ) ),
        ),
        array(
            'key'          => 'field_prod_back_text',
            'label'        => 'Текст зворотної сторони',
            'name'         => 'prod_back_text',
            'type'         => 'textarea',
            'rows'         => 4,
            'instructions' => 'Текст, що відображатиметься по центру зворотної сторони картки',
            'conditional_logic' => array( array( array(
                'field'    => 'field_prod_back_type',
                'operator' => '==',
                'value'    => '1',
            ) ) ),
        ),
    ),
    'location' => array( array( array(
        'param'    => 'post_type',
        'operator' => '==',
        'value'    => 'product',
    ) ) ),
) );

// ===================================
// CPT: Магазин — поля
// ===================================
acf_add_local_field_group( array(
    'key'    => 'group_cpt_store',
    'title'  => 'Дані магазину',
    'fields' => array(
        array(
            'key'   => 'field_store_address',
            'label' => 'Адреса',
            'name'  => 'store_address',
            'type'  => 'text',
        ),
        array(
            'key'   => 'field_store_address_note',
            'label' => 'Додаток до адреси (ринок, зупинка...)',
            'name'  => 'store_address_note',
            'type'  => 'text',
        ),
        array(
            'key'   => 'field_store_region',
            'label' => 'Область',
            'name'  => 'store_region',
            'type'  => 'select',
            'choices' => array(
                'region-a' => 'Region A',
                'region-b' => 'Region B',
                'region-c' => 'Region C',
                'region-d' => 'Region D',
            ),
            'allow_null' => 0,
        ),
        array(
            'key'   => 'field_store_map_url',
            'label' => 'Посилання на Google Maps',
            'name'  => 'store_map_url',
            'type'  => 'url',
        ),
    ),
    'location' => array( array( array(
        'param'    => 'post_type',
        'operator' => '==',
        'value'    => 'store',
    ) ) ),
) );

// ===================================
// Блок: Popular Products
// ===================================
acf_add_local_field_group( array(
    'key'    => 'group_popular_products',
    'title'  => 'Популярні позиції',
    'fields' => array(
        array(
            'key'   => 'field_pp_title',
            'label' => 'Заголовок',
            'name'  => 'pp_title',
            'type'  => 'text',
            'default_value' => '',
        ),
        array(
            'key'           => 'field_pp_products',
            'label'         => 'Продукти (оберіть до 3)',
            'name'          => 'pp_products',
            'type'          => 'relationship',
            'post_type'     => array( 'product' ),
            'filters'       => array( 'search' ),
            'max'           => 3,
            'return_format' => 'object',
            'instructions'  => 'Якщо не обрано — автоматично показуються 3 останніх продукти',
        ),
        array(
            'key'   => 'field_pp_btn_text',
            'label' => 'Текст кнопки',
            'name'  => 'pp_btn_text',
            'type'  => 'text',
            'default_value' => '',
        ),
        array(
            'key'   => 'field_pp_btn_url',
            'label'     => 'Посилання кнопки',
            'name'      => 'pp_btn_url',
            'type'      => 'page_link',
            'post_type' => array( 'page' ),
            'allow_null' => 1,
        ),
    ),
    'location' => array( array( array(
        'param'    => 'block',
        'operator' => '==',
        'value'    => 'acf/popular-products',
    ) ) ),
) );

// ===================================
// Блок: Stores Map (налаштування)
// ===================================
acf_add_local_field_group( array(
    'key'    => 'group_stores_map',
    'title'  => 'Карта магазинів',
    'fields' => array(
        array(
            'key'   => 'field_sm_title',
            'label' => 'Заголовок',
            'name'  => 'sm_title',
            'type'  => 'text',
            'default_value' => '',
        ),
        array(
            'key'   => 'field_sm_map_embed',
            'label' => 'Google Maps Embed URL',
            'name'  => 'sm_map_embed',
            'type'  => 'url',
            'default_value' => 'https://www.google.com/maps/d/embed?mid=1a0u_ltNHBsj5TBWSwCO1rrL2Pk7V1EI&ehbc=2E312F',
        ),
    ),
    'location' => array( array( array(
        'param'    => 'block',
        'operator' => '==',
        'value'    => 'acf/stores-map',
    ) ) ),
) );

// ===================================
// CPT: Магазин (store)
// ===================================
acf_add_local_field_group( array(
    'key'    => 'group_store',
    'title'  => 'Дані магазину',
    'fields' => array(
        array(
            'key'             => 'field_store_region',
            'label'           => 'Область',
            'name'            => 'store_region',
            'type'            => 'taxonomy',
            'taxonomy'        => 'store_region',
            'field_type'      => 'select',
            'allow_null'      => 0,
            'return_format'   => 'object',
            'save_terms'      => 1,
            'load_terms'      => 1,
        ),
        array(
            'key'   => 'field_store_address',
            'label' => 'Адреса',
            'name'  => 'store_address',
            'type'  => 'text',
        ),
        array(
            'key'          => 'field_store_address_note',
            'label'        => 'Примітка до адреси',
            'name'         => 'store_address_note',
            'type'         => 'text',
            'instructions' => '',
            'required'     => 0,
        ),
        array(
            'key'          => 'field_store_map_url',
            'label'        => 'Посилання на Google Maps',
            'name'         => 'store_map_url',
            'type'         => 'url',
            'instructions' => 'Посилання на точку в Google Maps (відкриється при кліку на адресу)',
            'required'     => 0,
        ),
    ),
    'location' => array( array( array(
        'param'    => 'post_type',
        'operator' => '==',
        'value'    => 'store',
    ) ) ),
) );

// ===================================
// Options Page: Налаштування сайту
// ===================================
acf_add_local_field_group( array(
    'key'    => 'group_site_options',
    'title'  => 'Налаштування сайту',
    'fields' => array(

        array(
            'key'          => 'field_social_links',
            'label'        => 'Соціальні мережі',
            'name'         => 'social_links',
            'type'         => 'repeater',
            'layout'       => 'table',
            'button_label' => 'Додати соціальну мережу',
            'sub_fields'   => array(
                array(
                    'key'   => 'field_social_name',
                    'label' => 'Назва',
                    'name'  => 'social_name',
                    'type'  => 'text',
                ),
                array(
                    'key'   => 'field_social_url',
                    'label' => 'Посилання',
                    'name'  => 'social_url',
                    'type'  => 'url',
                ),
                array(
                    'key'           => 'field_social_icon',
                    'label'         => 'Іконка (SVG)',
                    'name'          => 'social_icon',
                    'type'          => 'image',
                    'return_format' => 'array',
                    'preview_size'  => 'thumbnail',
                    'instructions'  => 'Завантажте SVG-файл іконки без фону',
                ),
            ),
        ),

        array(
            'key'           => 'field_footer_rights',
            'label'         => 'Текст прав (футер)',
            'name'          => 'footer_rights',
            'type'          => 'text',
            'default_value' => '',
        ),

    ),
    'location' => array( array( array(
        'param'    => 'options_page',
        'operator' => '==',
        'value'    => 'harvest-poultry-settings',
    ) ) ),
) );
