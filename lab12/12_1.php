<?php
$isSubmitted = ($_SERVER['REQUEST_METHOD'] === 'POST');
$age = '';

if ($isSubmitted) {
    $age = filter_input(INPUT_POST, 'age', FILTER_SANITIZE_SPECIAL_CHARS);
}
?>
<!doctype html>
<html><head>
    <title>Sticky age form</title>
</head>
<body>
<form method="POST">
    Age: <input name="age" value="<?= $age ?>">
    <input type="submit">
</form>
</body></html>
