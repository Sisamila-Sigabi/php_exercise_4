<?php

for ($i = 0; $i <= 10; $i++) {
    echo "i is equal to $i\n";
}

$cars = ['Jaguar F-Type', 'Supra', 'Porsche 911'];
for ($i = 0; $i < count($cars); $i++) {
    echo $cars[$i] . "\n";
}

foreach ($cars as $car) {
    echo $car . "\n";
}

$x = 0;
while ($x <= 5) {
    echo "X is equal to: $x\n";
    $x++;
}

$y = 6;
do {
    echo "Y is equal to: $y\n";
    $y++;
} while ($y <= 5);

function printMyName($name) {
    echo $name . "\n";
}
printMyName('Jack');

function multiply($a, $b) {
    return $a * $b;
}
echo multiply(5, 2) . "\n";

function arrayLooper($arr) {
    foreach ($arr as $item) {
        echo $item . "\n";
    }
}
arrayLooper(['Apple', 'Orange', 'Mango', 'Banana']);

?>
