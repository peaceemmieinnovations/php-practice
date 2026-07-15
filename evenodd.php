<?php
// evenodd_prime.php

echo "--- EVEN, ODD & PRIME CHECKER ---\n";

$num = 6; // change this to test with different numbers

// validate input
if (!is_numeric($num) || strpos($num, '.') !== false) {
    die("Please enter a valid whole number (no decimals).\n");
}

$num = (int)$num;

// EVEN or ODD
if ($num % 2 == 0) {
    echo "$num is EVEN.\n";
} else {
    echo "$num is ODD.\n";
}

// PRIME check
function isPrime($n) {
    if ($n <= 1) return false;

    for ($i = 2; $i <= sqrt($n); $i++) {
        if ($n % $i == 0) {
            return false;
        }
    }
    return true;
}

if (isPrime($num)) {
    echo "$num is PRIME.\n";
} else {
    echo "$num is NOT PRIME.\n";
}
?>