<?php
$im = imagecreatefrompng(__DIR__ . '/public/images/logo_bukit_asam.png');
$rgb = imagecolorat($im, 0, 0);
$colors = imagecolorsforindex($im, $rgb);
echo "Pixel 0,0: red={$colors['red']}, green={$colors['green']}, blue={$colors['blue']}, alpha={$colors['alpha']}\n";
