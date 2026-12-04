<?php
$f = fopen('C:/Users/ravi/.gemini/antigravity/brain/8bb1633b-6785-41c3-b0a9-36d2fe691970/.system_generated/logs/transcript_full.jsonl', 'r');
while(($line = fgets($f)) !== false) {
    if(strpos($line, '"step_index":1652') !== false) {
        $d = json_decode($line, true);
        file_put_contents('scratch/user_code_v34.txt', $d['content']);
        echo "Found! Length: " . strlen($d['content']);
        break;
    }
}
fclose($f);

