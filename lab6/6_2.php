<?php
while (true) {
    $userInput = readline("type something (a number to stop): ");

    if (is_numeric($userInput)) {
        break;
    }

    print "'$userInput' is not numeric\n";
}

print "'$userInput' is numeric";
