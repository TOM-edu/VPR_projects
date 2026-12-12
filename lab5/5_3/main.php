<?php
require_once __DIR__ . '/my_functions.php';

$result1 = which_is_larger(4, 5);
var_dump($result1);

$result2 = which_is_larger(21.5, 19.25);
var_dump($result2);

$result3 = which_is_larger(7, 7.5);
var_dump($result3);

$result4 = which_is_larger(3, 3);
var_dump($result4);
