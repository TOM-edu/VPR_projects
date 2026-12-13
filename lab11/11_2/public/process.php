<?php
$username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS);
?>
<!doctype html><html><head><title>Login</title></head><body>
Login data received for user: <?= $username ?>
</body></html>
