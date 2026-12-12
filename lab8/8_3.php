<?php
$oddNumbers = [1, 3, 5, 7, 9];
$evenNumbers = [2, 4, 6, 8];

$numbers = [...$oddNumbers, ...$evenNumbers];
print "combined: " . implode(', ', $numbers) . "\n";

sort($numbers);
print "sorted: " . implode(', ', $numbers) . "\n";
