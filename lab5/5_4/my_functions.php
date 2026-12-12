<?php
function capital_o(string $character = 'O', string $spacer = ' '): void
{
    $c = $character;
    $s = $spacer;

    print "$s$s$c$c$c$c$c$c$s$s\n";
    print "$s$c$c$s$s$s$s$c$c$s\n";
    print "$c$c$s$s$s$s$s$s$c$c\n";
    print "$c$c$s$s$s$s$s$s$c$c\n";
    print "$c$c$s$s$s$s$s$s$c$c\n";
    print "$s$c$c$s$s$s$s$c$c$s\n";
    print "$s$s$c$c$c$c$c$c$s$s\n";
}
