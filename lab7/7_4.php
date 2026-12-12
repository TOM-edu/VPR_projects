<?php
$ages = [23, 31, 55];

$numItems = count($ages);
$average = array_sum($ages) / $numItems;

print "number of items = $numItems\n";
print "average age = " . number_format($average, 2) . "\n";
