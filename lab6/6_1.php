<?php
do {
    $word = readline("enter a word (starting with a capital letter): ");
} while ($word != ucfirst($word));

print "you entered '$word'";
