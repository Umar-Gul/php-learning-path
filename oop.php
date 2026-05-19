<?php

class Car {

    public $brand = "Toyota";

    public function drive() {
        echo "Car is driving <br>";
    }

    public function stop() {
        echo "Car has stopped <br>";
    }   
}

// Object creation
$car1 = new Car();

echo $car1->brand;
echo "<br>";

$car1->drive();
$car1->stop();
echo "<br>";    
echo "<hr>";

// Properties and Methods
class Person {

    public $name = "Umar";
    public $age = 25;

    public function introduce() {
        echo "Hello, my name is " . $this->name . " and I am " . $this->age . " years old.<br>";
    }
}

$person1 = new Person();
$person1->introduce();
echo "<br>";

// Constructor
class Animal {

    public $species;

    public function __construct($species) {
        $this->species = $species;
    }

    public function getSpecies() {
        return $this->species;
    }
}

$animal1 = new Animal("Lion");
echo $animal1->getSpecies();
echo "<br>";
echo "<hr>";

class User {
    public $name = "Umar Gul";
    public $email = "example@email.com";

    public function displayInfo() {
        echo "User Name: " . $this->name . "<br>";
        echo "User Email: " . $this->email . "<br>" ;
    }
}

$user1 = new User();
$user1->displayInfo();
echo "<br>";

// $this keyword
class Book {

    public $title;
    public $author;

    public function __construct($title, $author) {
        $this->title = $title;
        $this->author = $author;
    }

    public function getInfo() {
        return "Title: " . $this->title . ", Author: " . $this->author;
    }
}   
$book1 = new Book("The Great Gatsby", "F. Scott Fitzgerald");
echo $book1->getInfo();
echo "<br>";
echo "<hr>";

// Inheritance
class Vehicle {

    public function start() {
        echo "Vehicle is starting <br>";
    }
}   
class Car2 extends Vehicle {

    public function drive() {
        echo "Car is driving <br>";
    }
}

class Car3 extends Vehicle {

    public function drive() {
        echo "TOYOTA is driving <br>";
    }
}
$car2 = new Car2();
$car2->start();
$car2->drive();
echo "<br>";

$car3 = new Car3();
$car3->start();
$car3->drive();
echo "<br>";



class Animals {

    public function eat() {
        echo "Eating... <br>";
    }
}

class Dog extends Animals {

    public function bark() {
        echo "Barking... <br>";
    }
}

$dog = new Dog();

$dog->eat();
$dog->bark();
echo "<hr>";

// Access Modifiers
 class UserInfo {
    public $name = "Umar";
    private $password = "secret123";

    public function showPassword() {
        return $this->password;
    }
 }
$userInfo = new UserInfo();
echo $userInfo->name;
echo "<br>";
// echo $userInfo->password; // This will cause an error because it's private   
echo $userInfo->showPassword(); // Accessing private property through a public method
echo "<br>";
echo "<hr>";

// Encapsulation
class Bank {
    private $balance = 1000;
    public function deposite($amount) {
        $this->balance += $amount;
    }
    public function getBalance() {
        return $this->balance;
    }
}
$account = new Bank();
// $account->balance; // This will cause an error because it's private
$account->deposite(500);
$account->deposite(5000);
$account->deposite(500);
echo "Current Balance: " . $account->getBalance();
echo "<br>";
echo "<hr>";    
// using getter and setter methods to access private properties
class Employee {
    private $salary;

    public function setSalary($salary) {
        $this->salary = $salary;
    }

    public function getSalary() {
        return $this->salary;
    }
}
$employee = new Employee();
$employee->setSalary(5000); 
echo "Employee Salary: " . $employee->getSalary();
echo "<br>";
echo "<hr>";


// Static Methods
class Math {
    public static function add($a, $b) {
        return $a + $b;
    }
}
echo Math::add(5, 10);
echo "<br>";
echo "<hr>";

// Abstract Classes
abstract class Birds {
 abstract public function fly() ;
 abstract public function stop() ;
}
class Sparrow extends Birds {
    public function fly() {
        echo "Sparrow is flying <br>";
    }
    public function stop() {
        echo "Sparrow has stopped <br>";
    }
}
$sparrow = new Sparrow();
$sparrow->fly(); 
$sparrow->stop();
echo "<br>";    
echo "<hr>";

// Interfaces
interface School {
    public function getName();
    public function getLocation();
    }
class MySchool implements School {
    public function getName() {
        return "ABC School";
    }
    public function getLocation() {
        return "New York";
    }
}
$school = new MySchool();
echo "School Name: " . $school->getName();
echo "<br>";
echo "School Location: " . $school->getLocation();
echo "<br>";
echo "<hr>";

// Traits
trait Logger {
    public function log($message) {
        echo "Log: " . $message . "<br>";
    }
}
class Application {
    use Logger;
}   
$app = new Application();
$app->log("Application has started");
echo "<br>";

// polymorphism
class Shape {
    public function area() {
        return 0;
    }
}   
class Circle extends Shape {
    private $radius;
    public function __construct($radius) {
        $this->radius = $radius;
    }
    public function area() {
        return pi() * pow($this->radius, 2);
    }
}
class Rectangle extends Shape {
    private $width;
    private $height;
    public function __construct($width, $height) {
        $this->width = $width;
        $this->height = $height;
    }
    public function area() {
        return $this->width * $this->height;
    }
}

$circle = new Circle(5);
echo "Area of Circle: " . $circle->area() . "<br>"; 
$rectangle = new Rectangle(4, 6);
echo "Area of Rectangle: " . $rectangle->area() . "<br>";
echo "<hr>";

class Product {

    public $name;
    public $price;

    public function __construct($name, $price) {
        $this->name = $name;
        $this->price = $price;
    }

    public function show() {
        echo $this->name . " - " . $this->price;
    }
}

$p1 = new Product("Laptop", 50000);
$p1->show();
echo "<br>";
$p2 = new Product("Phone", 20000);
$p2->show();
echo "<br>";
echo "<hr>";

class Student {

    public $name;
    public $age;

    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    public function display() {
        echo "Name: " . $this->name . ", Age: " . $this->age;

    }

}
$s1 = new Student("Umar", 25);
$s1->display();
echo "<br>";

class Employee2 {
    private $salary;

    public function __construct($salary) {
        $this->salary = $salary;
    }
    public function getSalary() {
        return $this->salary;
    }

}
$employee2 = new Employee2(5000);
echo "Employee Salary: " . $employee2->getSalary();
echo "<br>";
echo "<hr>";  

// inheritance 
class ParentClass {
    public function parentMethod() {
        echo "This is the parent method <br>";
    }
}

class ChildClass extends ParentClass {
    public function childMethod() {
        echo "This is the child method <br>";
    }
}
$child = new ChildClass();
$child->parentMethod();
$child->childMethod();
echo "<br>";
echo "<hr>";
