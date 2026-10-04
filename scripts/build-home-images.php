<?php
// Prepare the approved generated artwork as responsive, compressed WebP assets.
$root = dirname(__DIR__).'/public/images/';
$source = $argv[1] ?? '';
$heroSource = $argv[2] ?? '';
$sheet = imagecreatefrompng($source);
$names = ['prod-arch','prod-backdrop','prod-neon','prod-table','prod-rose','prod-sunflower','prod-lily','prod-ferrero','prod-kitkat','prod-dairy','prod-birthday-cake','prod-chocolate-cake','prod-cupcakes','prod-balloon-set','img-gift-basket','img-custom-mug'];
$cellW = imagesx($sheet) / 4;
$cellH = imagesy($sheet) / 4;
foreach ($names as $i => $name) {
    foreach ([640 => '', 240 => '-thumb'] as $size => $suffix) {
        $size = min($size, (int)$cellW - 4, (int)$cellH - 4);
        $out = imagecreatetruecolor($size, $size);
        imagecopyresampled($out, $sheet, 0, 0, (int)(($i % 4) * $cellW + 2), (int)(intdiv($i, 4) * $cellH + 2), $size, $size, (int)$cellW - 4, (int)$cellH - 4);
        imagewebp($out, $root.$name.$suffix.'.webp', 84);
        imagedestroy($out);
    }
}
$hero = imagecreatefrompng($heroSource);
foreach ([1600, 800] as $width) {
    $height = (int) round(imagesy($hero) * $width / imagesx($hero));
    $out = imagecreatetruecolor($width, $height);
    imagecopyresampled($out, $hero, 0, 0, 0, 0, $width, $height, imagesx($hero), imagesy($hero));
    imagewebp($out, $root.'celebration-hero-'.$width.'.webp', 84);
}
echo "Created 32 product variants and two hero sizes.\n";

if (isset($argv[3])) {
    $birthday = imagecreatefrompng($argv[3]);
    $cell = (int)(imagesx($birthday) / 2);
    foreach (array_slice($names, 0, 4) as $i => $name) {
        foreach ([640 => '', 240 => '-thumb'] as $size => $suffix) {
            $size = min($size, $cell - 4);
            $out = imagecreatetruecolor($size, $size);
            imagecopyresampled($out, $birthday, 0, 0, ($i % 2) * $cell + 2, intdiv($i, 2) * $cell + 2, $size, $size, $cell - 4, $cell - 4);
            imagewebp($out, $root.$name.$suffix.'.webp', 86);
        }
    }
}
if (isset($argv[4])) {
    $atlas = imagecreatefrompng($argv[4]);
    // Boundaries of the six independent panels in the approved category atlas.
    $panels = [
        'birthday' => [0, 0, 576, 793], 'balloons' => [576, 0, 415, 397],
        'basket' => [991, 0, 475, 397], 'flowers' => [1466, 0, 517, 793],
        'chocolate' => [576, 397, 415, 396], 'cake' => [991, 397, 475, 396],
    ];
    foreach ($panels as $name => [$x, $y, $w, $h]) {
        $out = imagecrop($atlas, ['x' => $x + 1, 'y' => $y + 1, 'width' => $w - 2, 'height' => $h - 2]);
        imagewebp($out, $root.'category-'.$name.'.webp', 86);
    }
}

foreach (['logo.jpg', 'footer-logo-transparent.png', 'footer-payment-logos.png'] as $file) {
    $sourceImage = imagecreatefromstring(file_get_contents($root.$file));
    imagepalettetotruecolor($sourceImage);
    imagealphablending($sourceImage, true);
    imagesavealpha($sourceImage, true);
    imagewebp($sourceImage, $root.pathinfo($file, PATHINFO_FILENAME).'.webp', 90);
}
