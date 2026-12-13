<?php
$hero = filter_input(INPUT_GET, 'hero', FILTER_SANITIZE_SPECIAL_CHARS);
?>
<!doctype html><html><head><title>Costume search</title></head><body>
You are looking for the costume: <?= $hero ?>
</body></html>
