<?php
/**
 * Image optimizer
 * Run: D:/Programming/OSPanel/modules/php/PHP_8.1/php.exe optimize-images.php
 */

$dir = __DIR__ . '/assets/images/';

$images = [
    'bg.jpg' => ['quality' => 75, 'type' => 'jpg'],
];

foreach ($images as $file => $opts) {
    $path = $dir . $file;
    if (!file_exists($path)) {
        echo "[$file] not found\n";
        continue;
    }

    $before = filesize($path);

    $info = getimagesize($path);
    if ($info['mime'] === 'image/jpeg') {
        $img = imagecreatefromjpeg($path);
        imagejpeg($img, $path, $opts['quality']);
        imagedestroy($img);
    }

    $after = filesize($path);
    $saved = round(($before - $after) / 1024, 1);
    $beforeKb = round($before / 1024, 1);
    $afterKb  = round($after  / 1024, 1);

    echo "[$file] {$beforeKb}KB → {$afterKb}KB (saved {$saved}KB)\n";
}

echo "\nDone.\n";
