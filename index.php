<?php
$name = "Umar Gul";
$age = 25;



echo "Hello, World!";
echo "My name is $name";
echo "and I am $age years old.";

$firstName = "Umar";
$lastName = "Gul";
$fullName = $firstName . " " . $lastName;
echo "My full name is $fullName.";

$name = "Umar";
$age = 24;
$city = "Peshawar";
$isStudent = true;

echo "
<h2>My name is $name.</h2>
<p> I am $age years old </p>
<p> I live in $city. </p>
";

var_dump($isStudent); 
echo "<hr>";

$a = 10;
$b = 5;
$sum = $a + $b;
echo "The sum of $a and $b is: $sum";

echo $a + $b; // 15
echo "<br>";

echo $a - $b; // 5
echo "<br>";

echo $a * $b; // 50
echo "<br>";

echo $a / $b; // 2
echo "<br>";

echo $a % $b; // 0
echo "<hr>";



$a = 12;
$b = "12";

var_dump($a == $b);   // true
echo "<br>";

var_dump($a === $b);  // false
echo "<hr>";


$age = 22;
$isStudent = true;

var_dump($age > 18 && $isStudent);

echo "<hr>";

$age = 16;

if ($age >= 18) {
    echo "Adult";
} else {
    echo "Minor";
}

echo "<hr>";

$marks = 75;

if ($marks >= 90) {
    echo "Grade A";
}
elseif ($marks >= 70) {
    echo "Grade B";
}
else {
    echo "Fail";
}
echo "<hr>";

$age = 20;

echo ($age >= 18) ? "You can vote" : "You cannot vote";

echo "<hr>";

echo "<h2>Switch Statement</h2>";

$day = "Friday";

switch ($day) {

    case "Monday":
        echo "Start of week";
        break;

    case "Friday":
        echo "Weekend coming";
        break;

    default:
        echo "Normal day";
}
echo "<hr>";
echo "<h2> Loop</h2>";
for ($i = 1; $i <= 5; $i++) {
    echo "Number: $i <br>";
} 
echo "<br>";
echo "<h2>While Loop</h2>";
$i = 1;
while ($i <= 5) {
    echo "Number: $i <br>";
    $i++;   
}

echo "<br>";
echo "<h2>Do-While Loop</h2>";
$i = 1;
do {
    echo "Number: $i <br>";
    $i++;
} while ($i <= 5);
echo "<br>";
echo "<h2>Foreach Loop</h2>";   
 $colors = ["Red", "Green", "Blue"];
foreach ($colors as $color) {
    echo "Color: $color <br>";
}

echo "<br>";
echo "<h2>Break Statements</h2>";
for ($i = 1; $i <= 10; $i++) {
    if ($i == 5) {
        break; 
    }
    echo "Number: $i <br>";
}

echo "<br>";
echo "<h2>Continue Statement</h2>";
for ($i = 1; $i <= 10; $i++) {
    if ($i == 3) {
        continue; 
    }
    echo "Number: $i <br>";
}



?>