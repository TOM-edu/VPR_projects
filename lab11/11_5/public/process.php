<?php
$metallicPaint = filter_has_var(INPUT_GET, 'metallicPaint');
$fogLights = filter_has_var(INPUT_GET, 'fogLights');
$reversingCamera = filter_has_var(INPUT_GET, 'reversingCamera');
?>
<!doctype html><html><head><title>Car options</title></head><body>
<h1>Your car options</h1>
<?php if ($metallicPaint): ?>
    <p>Confirmed: metallic paint</p>
<?php endif; ?>
<?php if ($fogLights): ?>
    <p>Confirmed: fog lights</p>
<?php endif; ?>
<?php if ($reversingCamera): ?>
    <p>Confirmed: reversing camera</p>
<?php endif; ?>
<?php if (!$metallicPaint && !$fogLights && !$reversingCamera): ?>
    <p>You did not select any options.</p>
<?php endif; ?>
</body></html>
