<?php
$lines = [
    'There was a young lady named Bright',
    'Whose speed was far faster than light;',
    'She set out one day',
    'In a relative way',
    'And returned the previous night.',
];

$file = __DIR__ . '/limerick.txt';

file_put_contents($file, implode("\n", $lines));

$text = file_get_contents($file);
print $text;
