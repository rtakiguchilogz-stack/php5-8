<?php

$mode = strtoupper(trim(readline("ソート方式を入力してください（SELECT / INSERT / MERGE / QUICK）: ")));

$data = [4, 5, 1, 3, 2, 9, 6, 8, 7];

switch ($mode) {
    case "SELECT":
        selectionSort($data);
        break;

    case "INSERT":
        insertionSort($data);
        break;

    case "MERGE":
        $data = mergeSort($data);
        break;

    case "QUICK":
        $data = quickSort($data);
        break;

    default:
        echo "入力エラー\n";
        exit;
}

echo implode(", ", $data) . "\n";


function selectionSort(&$arr)
{
    $n = count($arr);

    for ($i = 0; $i < $n - 1; $i++) {
        $min = $i;

        for ($j = $i + 1; $j < $n; $j++) {
            if ($arr[$j] < $arr[$min]) {
                $min = $j;
            }
        }

        $temp = $arr[$i];
        $arr[$i] = $arr[$min];
        $arr[$min] = $temp;
    }
}

function insertionSort(&$arr)
{
    $n = count($arr);

    for ($i = 1; $i < $n; $i++) {
        $key = $arr[$i];
        $j = $i - 1;

        while ($j >= 0 && $arr[$j] > $key) {
            $arr[$j + 1] = $arr[$j];
            $j--;
        }

        $arr[$j + 1] = $key;
    }
}

function mergeSort($arr)
{
    if (count($arr) <= 1) {
        return $arr;
    }

    $mid = floor(count($arr) / 2);

    $left = mergeSort(array_slice($arr, 0, $mid));
    $right = mergeSort(array_slice($arr, $mid));

    return merge($left, $right);
}

function merge($left, $right)
{
    $result = [];

    while (count($left) > 0 && count($right) > 0) {
        if ($left[0] < $right[0]) {
            $result[] = array_shift($left);
        } else {
            $result[] = array_shift($right);
        }
    }

    return array_merge($result, $left, $right);
}

function quickSort($arr)
{
    if (count($arr) <= 1) {
        return $arr;
    }

    $pivot = $arr[0];

    $left = [];
    $right = [];

    for ($i = 1; $i < count($arr); $i++) {
        if ($arr[$i] < $pivot) {
            $left[] = $arr[$i];
        } else {
            $right[] = $arr[$i];
        }
    }

    return array_merge(
        quickSort($left),
        [$pivot],
        quickSort($right)
    );
}
