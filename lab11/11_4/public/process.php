<?php
$ecoFriendly = filter_input(INPUT_GET, 'ecoFriendly');

if ($ecoFriendly == 'yes') {
    $message = 'We recommend that you buy an electric car.';
} else {
    $message = 'We recommend that you buy a gas car.';
}
?>
<!doctype html><html><head><title>Car recommendation</title></head><body>
<?= $message ?>
</body></html>
