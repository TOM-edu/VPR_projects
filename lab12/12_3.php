<?php
$isSubmitted = ($_SERVER['REQUEST_METHOD'] === 'POST');
$isValid = true;
$age = '';
$errorMessage = '';

if ($isSubmitted) {
    $age = filter_input(INPUT_POST, 'age', FILTER_SANITIZE_SPECIAL_CHARS);

    if (!is_numeric($age)) {
        $isValid = false;
        $errorMessage = 'invalid - age must be a number';
    }
}

if ($isSubmitted && $isValid) {
    $nextAge = $age + 1;
    print "You will be $nextAge years old after your next birthday.";
    die();
}
?>
<!doctype html>
<html><head>
    <title>Sticky age form</title>
    <style>.error { background-color: pink; padding: 1rem;}</style>
</head>
<body>
<form method="POST">
    <?php if ($isSubmitted && !$isValid): ?>
        <div class="error"><?= $errorMessage ?></div>
    <?php endif; ?>

    Age: <input name="age" value="<?= $age ?>">
    <input type="submit">
</form>
</body></html>
