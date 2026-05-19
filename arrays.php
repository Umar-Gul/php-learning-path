<?php
$color = ["Red", "Green", "Blue"];
$color[0] = "Yellow";
echo $color[0] . "<br>";
echo $color[1] . "<br>";
echo $color[2] . "<br>";
print_r($color);
echo "<hr>";

for ($i = 0; $i < count($color); $i++) {
    echo "Color: " . $color[$i] . "<br>";
}

// Using foreach
echo "<h2>Using foreach loop</h2>";
foreach ($color as $clr) {
    echo "Color:" . $clr . "<br>";
}


// Associative array
echo "<h2>Associative Array</h2>";
$user = [
    "name" => "Umar Gul",
    "age" => 24,
    "city" => "Karachi"
]   ;

echo "Name:" . $user["name"] . "<br>";
echo "Age:" . $user["age"] . "<br>";         
echo "City:" . $user["city"] . "<br>";


// Looping through associative array
echo "<h2>Looping through associative array</h2>";

foreach ($user as $key => $value) {
    echo ($key) . ": " . $value . "<br>";
}

// Multidimensional array
echo "<h2>Multidimensional Array</h2>";

$students = [
    [
        "name" => "Ali",
        "age" => 20,
        "city" => "Lahore"
    ],
    [
        "name" => "Sara",
        "age" => 22,
        "city" => "Islamabad"
    ],
    [
        "name" => "Ahmed",
        "age" => 21,
        "city" => "Karachi"
    ]       
];

echo "<h2>Accessing Multidimensional Array</h2>";
echo $students[0]["name"] . "<br>";
echo $students[1]["name"] . "<br>";
echo $students[2]["name"] . "<br>";

echo $students[0]["age"] . "<br>";
echo $students[1]["age"] . "<br>";
echo $students[2]["age"] . "<br>";

echo $students[0]["city"] . "<br>";
echo $students[1]["city"] . "<br>";         
echo $students[2]["city"] . "<br>";
echo "<hr>";

echo $students[0]["name"] . " is " . $students[0]["age"] . " years old and lives in " . $students[0]["city"] . ".<br>";
echo $students[1]["name"] . " is " . $students[1]["age"] . " years old and lives in " . $students[1]["city"] . ".<br>";
echo $students[2]["name"] . " is " . $students[2]["age"] . " years old and lives in " . $students[2]["city"] . ".<br>";         

// Useful Array Functions
echo "<h2>Useful Array Functions</h2>";

$colors = ["red", "blue", "green"];

echo count($colors);
echo "<br>";

array_push($colors, "yellow");
print_r($colors);
echo "<br>";

array_pop($colors);
print_r($colors);
echo "<br>";

array_shift($colors);
print_r($colors);
echo "<br>";

array_unshift($colors, "purple");
print_r($colors);

// in_array function
echo "<h2>in_array function</h2>";  
if (in_array("black", $colors)) {
    echo "Black is in the array.";
} else {        
    echo "Black is not in the array.";
}    








?>

