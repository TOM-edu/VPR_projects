<?php
$isSubmitted = ($_SERVER['REQUEST_METHOD'] === 'POST');
$isValid = true;
$email = '';
$errorMessage = '';

if ($isSubmitted) {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_SPECIAL_CHARS);

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $isValid = false;
        $errorMessage = 'invalid - the email address is not valid';
    }
}

if ($isSubmitted && $isValid) {
    print "Thank you! Your email address $email has been accepted.";
    die();
}
?>
<!doctype html>
<html><head>
    <title>Sticky email form</title>
    <style>.error { background-color: pink; padding: 1rem;}</style>
</head>
<body>
<form method="POST">
    <?php if ($isSubmitted && !$isValid): ?>
        <div class="error"><?= $errorMessage ?></div>
    <?php endif; ?>

    Email: <input name="email" value="<?= $email ?>">
    <input type="submit">
</form>
</body></html>
