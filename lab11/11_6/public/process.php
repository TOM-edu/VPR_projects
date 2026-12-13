<?php
$extras = filter_input(INPUT_GET, 'extras', FILTER_SANITIZE_SPECIAL_CHARS, FILTER_REQUIRE_ARRAY);

if (!is_array($extras)) {
    $extras = [];
}
?>
<!doctype html><html><head><title>Car options</title></head><body>
<h1>Your car options</h1>
<?php foreach ($extras as $extra): ?>
    <p>Confirmed: <?= $extra ?></p>
<?php endforeach; ?>
<?php if (count($extras) == 0): ?>
    <p>You did not select any options.</p>
<?php endif; ?>
</body></html>
