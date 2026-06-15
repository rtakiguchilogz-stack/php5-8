<?php

$data = [2, 9, 7, 5, 8, 1, 3, 4, 6];

$target = (int)readline("探す数値を入力してください: ");

$count = 0;
$index = -1;

for ($i = 0; $i < count($data); $i++) {
    $count++;

    if ($data[$i] == $target) {
        $index = $i;
        break;
    }
}

echo "探索回数{$count}回\n";

if ($index != -1) {
    echo "要素はインデックス{$index}にあります。\n";
} else {
    echo "要素は見つかりませんでした。\n";
}