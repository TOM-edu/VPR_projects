<?php
$age = filter_input(INPUT_POST, 'age', FILTER_VALIDATE_INT);

if (is_int($age)) {
    $nextAge = $age + 1;
    $message = "You will be $nextAge years old on your next birthday.";
} else {
    $message = 'Please enter your age as a whole number.';
}
?>
<!doctype html><html><head><title>Next birthday</title></head><body>
<?= $message ?>
</body></html>
