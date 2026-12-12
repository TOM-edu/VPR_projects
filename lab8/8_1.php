<?php
$heights = [
    'Fred' => 1.82,
    'Joelle' => 1.55,
    'Robin' => 1.70,
];

foreach ($heights as $name => $height) {
    print "$name\t" . number_format($height, 2) . "\n";
}
