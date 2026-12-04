<?php
$imgPath = 'C:/Users/ravi/.gemini/antigravity/brain/8bb1633b-6785-41c3-b0a9-36d2fe691970/.user_uploaded/media_1793861297950_da0f3bb4.png';
$im = imagecreatefrompng($imgPath);
$w = imagesx($im);
$h = imagesy($im);

// Let's find rows with red text (the search highlight is red: "Gudang HANDAK TAL")
// In RGB, red has high R, low G, low B (e.g. R > 180, G < 80, B < 80)
$redY = [];
for ($y = 0; $y < $h; $y++) {
    for ($x = 0; $x < $w; $x++) {
        $rgb = imagecolorat($im, $x, $y);
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;
        if ($r > 200 && $g < 80 && $b < 80) {
            $redY[] = $y;
            break;
        }
    }
}

echo "Red lines found at Y: " . implode(', ', array_unique($redY)) . "\n";

// Also find the Camera tab
// Let's sample colors down column x=60

