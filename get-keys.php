<?php
$groups = [
    'group_hero', 'group_brand_slider', 'group_numbers', 'group_product_cta',
    'group_why_us', 'group_about_hero', 'group_quality', 'group_products_grid',
    'group_popular_products', 'group_vacancies_hero', 'group_cooperation', 'group_stores_map',
];

$dir = __DIR__ . '/acf-json/';

foreach ($groups as $group) {
    $file = $dir . $group . '.json';
    if (!file_exists($file)) { echo "$group: NOT FOUND\n"; continue; }
    $data = json_decode(file_get_contents($file), true);
    echo "\n=== {$group} ===\n";
    foreach ($data['fields'] as $f) {
        echo "  {$f['key']} | {$f['name']} | {$f['type']}\n";
        if (!empty($f['sub_fields'])) {
            foreach ($f['sub_fields'] as $sf) {
                echo "    {$sf['key']} | {$sf['name']} | {$sf['type']}\n";
            }
        }
    }
}
