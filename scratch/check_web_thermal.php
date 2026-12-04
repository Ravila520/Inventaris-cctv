<?php
foreach ([1, 2, 3] as $p) {
    $html = file_get_contents("http://127.0.0.1:8000/cctv?category=thermal&page=$p");
    echo "================ PAGE $p ================\n";
    if (preg_match('/<p>Menampilkan (.*?)<\/p>/', $html, $m)) {
        echo strip_tags($m[0]) . "\n";
    }
    if (preg_match_all('/<strong class="cell-text"[^>]*>(.*?)<\/strong>/s', $html, $m)) {
        foreach ($m[1] as $idx => $camName) {
            $num = (($p - 1) * 10) + $idx + 1;
            echo "$num. " . trim($camName) . "\n";
        }
    }
}
