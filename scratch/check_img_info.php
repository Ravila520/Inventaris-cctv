<?php
$imgPath = 'C:/Users/ravi/.gemini/antigravity/brain/8bb1633b-6785-41c3-b0a9-36d2fe691970/.user_uploaded/media_1793861297950_da0f3bb4.png';
$info = getimagesize($imgPath);
echo "Image: " . $info[0] . "x" . $info[1] . "\n";

