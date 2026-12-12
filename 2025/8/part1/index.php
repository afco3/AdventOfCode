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

    $pairs = array_slice($pairs, 0, 1000);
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
}

$usedBoxes = array_merge(...$circuits);

$unusedBoxes = array_diff($boxes, $usedBoxes);

foreach ($unusedBoxes as $box) {
    $circuits[] = [$box];
}

usort($circuits, function ($c1, $c2) {
    return count($c1) < count($c2);
});

dump(count($circuits[0]) * count($circuits[1]) * count($circuits[2]));

dd($circuits);


function getDistance($box1, $box2) {
    $dx = abs($box1[0]-$box2[0]);
    $dy = abs($box1[1]-$box2[1]);
    $dz = abs($box1[2]-$box2[2]);
    return sqrt($dx**2 + $dy**2 + $dz**2);
}
































exit;

$circuits = [];

for ($i=0; $i < 10; $i++) {
    for ($j=0; $j < count($boxes); $j++) {
        $box = $boxes[$j];
        $min = 99999999999;
        $box2 = null;
        for ($k=0; $k < count($boxes); $k++) {
            $tmp = $boxes[$k];
            if ($box === $tmp) continue;
            $dx = abs($box[0]-$tmp[0]);
            $dy = abs($box[1]-$tmp[1]);
            $dz = abs($box[2]-$tmp[2]);
            $d = sqrt($dx**2 + $dy**2 + $dz**2);

            if ($min > $d) {
                $min = $d;
                $box2 = $tmp;
            }
        }

        $isNew = true;
        foreach ($circuits as $key => $circuit) {
            if (in_array($box, $circuit)) {
                $circuits[$key][] = $box2;
                $isNew = false;
            } else if (in_array($box2, $circuit)) {
                $circuits[$key][] = $box;
                $isNew = false;
            }
        }
        if ($isNew) {
            $circuits[] = [$box, $box2];
        }
    }
}

foreach ($circuits as $key => $circuit) {
    dump($key . " " . count($circuit));
}

dd($circuits);