<?php 

// Variables
$x = 10;
$y = '10';

// Conditional Operators
var_dump($x == $y);   // true, values equal (type not checked)
var_dump($x === $y);  // false, values equal but types differ
var_dump($x != $y);   // false, values are equal
var_dump($x <> $y);   // false, same as !=
var_dump($x !== $y);  // true, types differ
var_dump($x < $y);    // false
var_dump($x > $y);    // false
var_dump($x <= $y);   // true
var_dump($x >= $y);   // true

// Logical Operators
$a = 10;
$b = 20;

var_dump($a == 10 and $b == 20);  // true
var_dump($a == 10 or $b == 20);   // true
var_dump($a == 10 xor $b == 20);  // false (both true, XOR is false)
var_dump($a == 10 && $b == 20);   // true (both true)
var_dump($a == 10 || $b == 20);   // true (either true)

var_dump(!($x == 5));  // true, $x is not 5
