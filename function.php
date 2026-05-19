<?php
// Functions in PHP

function sayHello() {

    echo "Hello Umar";
}

sayHello();
echo "<br>";

function greet($name) {

    echo "Hello " . $name . " from parameter";
}
greet("Umar");
echo "<br>";


function add($num1, $num2) {

    echo $num1 + $num2;
}

add(10, 5);
echo "<br>";

//Multiple Parameters
function multiply($num1, $num2) {

    return $num1 * $num2;
}       
$result = multiply(10, 5);
echo "The multiplication of two numbers is: " .  $result;
echo "<br>";

// Return Statement
function divide($num1, $num2) {

    if ($num2 == 0) {
        return "Cannot divide by zero";
    }
    return $num1 / $num2;
}
$result = divide(10, 5);
echo "The division of two numbers is: " . $result;
echo "<br>";

// Default Parameters
function greetUser($name = "Guest") {

    echo "Hello " . $name;
}   
greetUser();
echo "<br>";

//Type Declaration
function addNumbers(int $num1, int $num2) {

    return $num1 + $num2;
}
$result = addNumbers(10, 5);
echo "The sum of two numbers is: " . $result;
echo "<br>";    

// Variable Scope

// LOCAL SCOPE
function localScope() {

    $localVar = "I am a local variable";
    echo $localVar;
}
localScope();
echo "<br>";    

// GLOBAL SCOPE

$name = "Umar";

function showName() {

    global $name;

    echo $name;
}

showName();
echo "<br>";    

// Anonymous Functions (Closures)
$greet = function($name) {

    echo "Hello " . $name;
};  
$greet("Umar");
echo "<br>";

// Closures with use()
$message = "Hello from closure";    
$closure = function() use ($message) {

    echo $message;
};
$closure();
echo "<br>";

// Arrow Functions
$numbers = [1, 2, 3, 4, 5];
$squared = array_map(fn($num) => $num * $num, $numbers);
print_r($squared);
echo "<br>";

$multiply = fn($a, $b) => $a * $b;

echo $multiply(5, 4);
echo "<br>";

// strlen()
$string = "Hello World";
echo "The length of the string is: " . strlen($string);
echo "<br>";

function calculateTotal($price, $quantity) {

    return $price * $quantity;
}

$total = calculateTotal(500, 3);

echo "Total: " . $total;
echo "<br>";

// Checking even/odd
function checkEvenOdd($number) {

    if ($number % 2 == 0) {
        return "Even";
    } else {
        return "Odd";
    }
}   
$result = checkEvenOdd(10);
echo "The number is: " . $result;








?>