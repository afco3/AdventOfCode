<?php
include "../../../includes/debug.php";

$content = file_get_contents("./input.txt");

$boxes = explode("\n", $content);

// dd($boxes);

$pairs = [];


for ($i=0; $i < count($boxes); $i++) {
    $box1 = $boxes[$i];
    for ($j=0; $j < count($boxes); $j++) {
        $box2 = $boxes[$j];

        if ($box1 == $box2) continue;
        if (isset($pairs[$box2."_".$box1])) continue;

        $pairs[$box1."_".$box2] = getDistance(explode(',', $box1), explode(',', $box2));
    }

    asort($pairs);

    $pairs = array_slice($pairs, 0, 100000);
}

// dump(count($pairs));
// dd($pairs);

$circuits = [];

foreach ($pairs as $pair => $distance) {
    list($box1, $box2) = explode('_', $pair);
            
    $circuitKey1 = $circuitKey2 = null;
    foreach ($circuits as $key => $circuit) {
        if (in_array($box1, $circuit)) $circuitKey1 = $key;
        if (in_array($box2, $circuit)) $circuitKey2 = $key;

        if (! is_null($circuitKey1) && ! is_null($circuitKey2)) break;
    }

    if (! is_null($circuitKey1) && ! is_null($circuitKey2)) {
        if ($circuitKey1 != $circuitKey2) {
            $circuits[$circuitKey1] = array_merge($circuits[$circuitKey1], $circuits[$circuitKey2]);
            unset($circuits[$circuitKey2]);
        }
    } else if (! is_null($circuitKey1)) {
        $circuits[$circuitKey1][] = $box2;
    } else if (! is_null($circuitKey2)) {
        $circuits[$circuitKey2][] = $box1;
    } else {
        $circuits[] = [
            $box1,
            $box2,
        ];
    }

    $circuits = array_values($circuits);

    if (count($circuits[0]) == 1000) {
        dump(explode(',', $box1)[0] * explode(',', $box2)[0]);
        dd($circuits);
    }
}

function getDistance($box1, $box2) {
    $dx = abs($box1[0]-$box2[0]);
    $dy = abs($box1[1]-$box2[1]);
    $dz = abs($box1[2]-$box2[2]);
    return sqrt($dx**2 + $dy**2 + $dz**2);
}