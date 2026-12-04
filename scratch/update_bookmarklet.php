<?php
$code = file_get_contents(__DIR__ . '/../public/hikcentral_bot.js');
file_put_contents(__DIR__ . '/../public/bookmarklet.txt', 'javascript:' . rawurlencode($code));
echo 'Bookmarklet updated: ' . strlen(file_get_contents(__DIR__ . '/../public/bookmarklet.txt')) . ' bytes' . PHP_EOL;

