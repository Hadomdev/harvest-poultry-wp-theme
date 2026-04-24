<?php
/**
 * CSS Bundle builder
 * Run: D:/Programming/OSPanel/modules/php/PHP_8.1/php.exe build-css.php
 */

$css_dir    = __DIR__ . '/assets/css/';
$main_file  = $css_dir . 'main.css';
$bundle_out = $css_dir . 'bundle.css';

$main = file_get_contents( $main_file );

// Extract @import order
preg_match_all('/@import\s+url\(\.?\/?(.+?)\);/m', $main, $matches);
$imports = $matches[1];

$bundle = '';

// Inline each imported file
foreach ( $imports as $import ) {
    $path = $css_dir . ltrim( $import, './' );
    if ( file_exists( $path ) ) {
        $bundle .= "\n/* === " . basename( $path ) . " === */\n";
        $bundle .= file_get_contents( $path );
        $bundle .= "\n";
    } else {
        echo "NOT FOUND: $path\n";
    }
}

// Append main.css content without @import lines
$main_clean = preg_replace('/@import\s+url\([^)]+\);\n?/m', '', $main);
$bundle .= "\n/* === main.css === */\n" . $main_clean;

file_put_contents( $bundle_out, $bundle );

$size = round( filesize( $bundle_out ) / 1024, 1 );
echo "bundle.css created: {$size} KB\n";
