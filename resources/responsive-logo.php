<?php

// Generate a display-resolution copy for srcset. The original is also the fallback.
if (PHP_SAPI !== 'cli' || !extension_loaded('gd')) {
    exit(1);
}
$dir = __DIR__.'/../public/assets/img/';
$source = imagecreatefrompng($dir.'logo.png');
$width = 525; // 3x the maximum header width
$height = (int) round($width * imagesy($source) / imagesx($source));
$target = imagecreatetruecolor($width, $height);
imagealphablending($target, false);
imagesavealpha($target, true);
imagecopyresampled($target, $source, 0, 0, 0, 0, $width, $height, imagesx($source), imagesy($source));
if (!imagepng($target, $dir.'logo-525.png', 9)) {
    exit(1);
}

