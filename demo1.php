<?php

$age = 16;
$ave = 85;

// If statement
if ($age >= 18) {
    echo 'You are allowed to vote';
}

echo '<br>';

// If-else statement
if ($ave >= 75) {
    echo 'Your average is passed';
} else {
    echo 'Your average is failed';
}

echo '<br>';

// Nested if statement
if ($age >= 18) {
    echo 'You are allowed to vote';
} else {
    if ($age == 17) {
        echo 'Wait for 1 year to vote..';
    } else {
        echo 'You are not allowed to vote';
    }
}

echo '<br>';

// If-elseif-else statement
if ($ave == 100) {
    echo 'Your average is excellent';
} elseif ($ave >= 90) {
    echo 'Your average is Very Good';
} elseif ($ave >= 80) {
    echo 'Your average is Good';
} else {
    echo 'Your average is failed..';
}

?>
