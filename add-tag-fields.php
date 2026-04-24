<?php
/**
 * Adds "Tag" select field next to each title field in ACF JSON groups.
 * Run: D:/Programming/OSPanel/modules/php/PHP_8.1/php.exe add-tag-fields.php
 */

$dir = __DIR__ . '/acf-json/';

$choices = ['h1' => 'h1', 'h2' => 'h2', 'h3' => 'h3', 'h4' => 'h4', 'h5' => 'h5', 'h6' => 'h6', 'div' => 'div'];

function make_tag_field($key, $name, $default, $choices) {
    return [
        'key'           => $key,
        'label'         => 'Tag',
        'name'          => $name,
        'aria-label'    => '',
        'type'          => 'select',
        'instructions'  => '',
        'required'      => false,
        'conditional_logic' => false,
        'wrapper'       => ['width' => '20', 'class' => '', 'id' => ''],
        'choices'       => $choices,
        'default_value' => $default,
        'return_format' => 'value',
        'multiple'      => 0,
        'allow_null'    => 0,
        'ui'            => 1,
        'ajax'          => 0,
        'placeholder'   => '',
    ];
}

// Config: [group_file, title_field_name, tag_field_key, tag_field_name, default_tag, is_subfield_of]
$config = [
    ['group_hero',             'hero_title',      'field_hero_title_tag',   'hero_title_tag',   'h1', null],
    ['group_brand_slider',     'bs_title',        'field_bs_title_tag',     'bs_title_tag',     'h2', null],
    ['group_numbers',          'num_title',       'field_num_title_tag',    'num_title_tag',    'h2', null],
    ['group_product_cta',      'pcta_title',      'field_pcta_title_tag',   'pcta_title_tag',   'h2', null],
    ['group_about_hero',       'ah_title',        'field_ah_title_tag',     'ah_title_tag',     'h2', null],
    ['group_quality',          'q_title',         'field_q_title_tag',      'q_title_tag',      'h2', null],
    ['group_products_grid',    'pg_title',        'field_pg_title_tag',     'pg_title_tag',     'h2', null],
    ['group_popular_products', 'pp_title',        'field_pp_title_tag',     'pp_title_tag',     'h2', null],
    ['group_vacancies_hero',   'vh_title',        'field_vh_title_tag',     'vh_title_tag',     'h2', null],
    ['group_cooperation',      'coop_title',      'field_coop_title_tag',   'coop_title_tag',   'h2', null],
    ['group_stores_map',       'sm_title',        'field_sm_title_tag',     'sm_title_tag',     'h2', null],
    // why_us — title is inside repeater wu_slides
    ['group_why_us',           'wu_slide_title',  'field_wu_slide_title_tag', 'wu_slide_title_tag', 'h2', 'wu_slides'],
];

function insert_tag_after_title(&$fields, $title_name, $tag_field) {
    foreach ($fields as $i => $f) {
        if ($f['name'] === $title_name) {
            // already exists?
            if (isset($fields[$i+1]) && $fields[$i+1]['name'] === $tag_field['name']) {
                echo "  already exists, skip\n";
                return false;
            }
            // set title width to 80%
            $fields[$i]['wrapper']['width'] = '80';
            // insert tag field after
            array_splice($fields, $i + 1, 0, [$tag_field]);
            return true;
        }
        // recurse into sub_fields
        if (!empty($f['sub_fields'])) {
            if (insert_tag_after_title($fields[$i]['sub_fields'], $title_name, $tag_field)) {
                return true;
            }
        }
    }
    return false;
}

foreach ($config as $c) {
    [$group, $title_name, $tag_key, $tag_name, $default, $parent_repeater] = $c;
    $file = $dir . $group . '.json';

    if (!file_exists($file)) {
        echo "[$group] NOT FOUND\n";
        continue;
    }

    $data = json_decode(file_get_contents($file), true);
    $tag_field = make_tag_field($tag_key, $tag_name, $default, $choices);

    $inserted = insert_tag_after_title($data['fields'], $title_name, $tag_field);

    if ($inserted) {
        $data['modified'] = time();
        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        echo "[$group] added '$tag_name' after '$title_name'\n";
    } else {
        echo "[$group] '$title_name' not found or tag already exists\n";
    }
}

echo "\nDone.\n";
