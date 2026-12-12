<?php
$url = 'https://jsonplaceholder.typicode.com/todos/1';

$jsonString = file_get_contents($url);
$data = json_decode($jsonString, true);

var_dump($data);
