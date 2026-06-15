<?php

$numbers = [5, 2, 7, 9, 8, 1, 3, 6, 4];
$count = count($numbers);

$round = 1;

for ($i = 0; $i < $count - 1; $i++) {
    for ($j = 0; $j < $count - 1 - $i; $j++) {

        if ($numbers[$j] > $numbers[$j + 1]) {
            $temp = $numbers[$j];
            $numbers[$j] = $numbers[$j + 1];
            $numbers[$j + 1] = $temp;
        }

        echo "入れ替え{$round}回目\n";
        print_r($numbers);
        echo "\n";

        $round++;
    }
}

echo "結果\n";
print_r($numbers);

?>