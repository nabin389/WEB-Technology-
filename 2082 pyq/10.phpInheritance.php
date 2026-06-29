<?php
echo "Hello word";
class Person{
    public $name;
    public $address;

    function putData($name, $address){
        $this->name = $name;
        $this->address = $address;
    }
    function getData(){
        echo "Name: ".$this->name;
        echo "<br>";
        echo "Address: ". $this->address;
        echo "<br>";
    }

}
class Student extends Person{
    public $roll;
    public $faculty;

    function putStudentData($name, $address, $roll, $faculty){
        $this->putData($name,$address);
        $this->roll = $roll;
        $this->faculty = $faculty;
    }

    function getStudentData(){
        $this->getData();
        echo "Roll: ".$this->roll;
        echo "<br>";
        echo "Faculty: ". $this->faculty;

    }
}
echo "<br>";
$obj = new Student();
$obj->putStudentData("nabin", "Waling", 1,"CSIT");
$obj->getStudentData();
?>













<!-- using construceor this method is used function __construct() and parent::__construct() -->
 <?php

// Parent Class
class Person{
    public $name;
    public $address;

    // Constructor of parent class
    function __construct($name, $address){
        $this->name = $name;
        $this->address = $address;
    }

    function displayPerson(){
        echo "Name: ".$this->name."<br>";
        echo "Address: ".$this->address."<br>";
    }
}

// Child Class
class Student extends Person{
    public $roll;
    public $faculty;

    // Constructor of child class
    function __construct($name, $address, $roll, $faculty){

        // Calling parent constructor
        parent::__construct($name, $address);

        $this->roll = $roll;
        $this->faculty = $faculty;
    }

    function displayStudent(){

        // Calling parent function
        $this->displayPerson();

        echo "Roll No: ".$this->roll."<br>";
        echo "Faculty: ".$this->faculty."<br>";
    }
}

// Object creation
$obj = new Student("Nabin", "Butwal", 12, "BSc CSIT");

echo "<h2>Student Details</h2>";

// Display data
$obj->displayStudent();

?>