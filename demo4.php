<?php

//function:
// is a block of statement that can be used repeatedly in a program
//will not execute when a page loads
//executed by a call to the funvction

//simple


function sayHello(){
    echo "Hello";
}

//call 


//function return a value
function sayGoodbye(){
    return "Goodbye";
}

sayGoodbye();

//echo sayGoodbye(); //directly print the return value

//store return val to var
$goodbye = sayGoodbye();

echo $goodbye;



?>