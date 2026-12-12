<?php
for ($i = 1; $i <= 21; $i++) {
    if ($i % 3 != 0) {
        continue;
    }

    print "$i\n";
}
