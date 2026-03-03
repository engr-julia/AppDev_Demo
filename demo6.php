<?php

// global scope
$name = 'Luffy';

function sayHello(){
    global $name;
    echo 'Hello ' . $name;
}

// function call example
// sayHello();

function sayGoodbye(){
    $names = ['Luffy', 'Zoro', 'Sanji'];
    echo 'Goodbye ' . $names[0];
}

// function call example
// sayGoodbye();

// If you want to output value outside function, define variable globally
$names = ['Luffy', 'Zoro', 'Sanji'];
echo $names[0];

?>