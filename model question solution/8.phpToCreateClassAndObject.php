
<!-- queston no 8 
 how can you define class and objects in php? Write a php script to create class and object. -->
<?php
// // echo "hello world";
// $servername = "localhost";
// $username = "root";
// $password = "";
// $dbname = "college";

// $conn = mysqli_connect($servername, $username, $password, $dbname);
// if($conn){
//     echo "connection success";
// }
// else{
//     echo "connection failed: ".mysqli_connect_error();
// }

// $sql = "insert into student (name,email) values ('1subedi', 'subedinabin388@gmail.com');";
// $sql .= "insert into student (name,email) values ('2honorable', 'datainserted');";
// $result = mysqli_multi_query($conn, $sql);
// if($result){
//     echo "Recored inserted successfully";
// }else{
//     echo "Error". $sql. "<br>". mysqli_error($sql);
// }

// mysqli_close($conn);

?>

<!-- 11 cocept of inheritance in php  -->

<?php
// practice of class and object in php 
// example of class in php 
// class Student{
//     public $name;
//     public $age;
//     function display(){
//         echo "Name: ".$this->name;
//         echo "<br>";
//         echo "Age: ".$this->age;
//     }
// }

// $s1 = new Student;
// $s1->name = "Nabin";
// $s1->age = "25";
// $s1->display();
// echo "<br>";
?>
<!-- encapsulation in php  -->
 <?php
// class student{
//     private $name;
//     function setName($n){
//         $this->name = $n;
//     }
//     function getName(){
//         echo "Name: ".$this->name;
//     }
// }
// $s1 = new student();
// $s1->setName("xyx company");
// $s1->getName();
 ?>

 <!-- Inheritance in php oop  -->
  <?php
//   class Person{
//     public $name;
//     public $age;

//     function showPerson(){
//         // echo "Name: ".$this->name;
//         echo "Name: ". $this->name;
//         echo "<br>";
//         echo "Age:". $this->age;
//     // }
//   }
//   }

//   class Student extends Person{
//     public $roll;
//     function showRollno(){
//         echo "Rollno: ". $this->roll;
//     }
//   }
//   $s1 = new Student();
//   $s1->name = "nitesh";
//   $s1->age = "nitesh";
//   $s1->roll = "1";
//   $s1->showPerson();  echo "<br>";

//   $s1->showRollno();

// next version 
// class Person{
//     public $name;
//     public $address;

//     function displayDetails(){
//         echo "Name: ". $this->name;
//         echo "<br>";
//         echo "Address: " .$this->address;
//     }
// }

// class Student extends Person{
//     public $roll;
//     function getData($name, $address, $roll){
//         $this->name = $name;
//         $this->address = $address;
//         $this->roll = $roll;
//     }

//     function displayData(){
//         $this->displayDetails();
//         echo "<br>";
//         echo "Roll: ". $this->roll;
//     }
// }

// $s1 = new Student();
// $s1->getData("Adam", "xyz address", "1");
// $s1->displayData();
  ?>

  <!-- constructor in php oop  -->
   <?php
//    class Students{
//     public $name;
//     public $age;

//     function __construct($n, $a){
//         // $name = $this->n;
//         // $age = $this->a;
//         $this->name = $n;
//         $this->age = $a;
//     }
//     function __destruct(){
//         echo "<br>";
//         echo "Distructor is called";
//     }
//     function display(){
//         echo "Name: ". $this->name;
//         echo "<br>";
//         echo "Age: ". $this->age;
//     }
//    }
//    $s1 = new Students("Nabin", 25);
//    $s1->display();
   ?>

<!-- practice example of inhritance using php  -->
   <?php
   class Person{
    public $name;
    public $age;
    // function putData($n, $a){
    //     $this->name = $n;
    //     $this->age = $a;
    // }
    function getData(){
        echo "Name: ". $this->name;
        echo "<br>";
        echo "Age: ".$this->age;
    }
   }

   class Student extends Person{
    public $roll;
    function putStudentData($n,$a,$r){
        $this->name = $n;
        $this->age = $a;
        $this->roll = $r;
    }

    function getStudentData(){
        $this->getData();
        echo "<br>";
        echo "Roll: ". $this->roll;
    }
   }

   $s1 = new Student();
   $s1->putStudentData("prakash", 51, 25);
   $s1->getStudentData();
   ?>







<!-- practice by me  -->
   <?php
   echo "<br>";
   echo "practice by me";

   class persons{
    public $name;
    public $age;
    // function putInput($n, $a){
    //     $this->name = $n;
    //     $this->age = $a;
    // }
    // function getData(){
    //     echo $this->name;
    //     echo "<br>";
    //     echo $this->age;
    // }
   }

   class students extends persons{
    public $roll;
    function putInput($name, $age, $roll){
        $this->name = $name;
        $this->age = $age;            
        $this->roll = $roll;
    }
    function getData(){
                echo "<br>";
        echo "<br>";

        echo $this->name;        echo "<br>";

        echo $this->age;        echo "<br>";

        echo $this->roll;        echo "<br>";

    }
   }

   $obj = new students();
   $obj->putInput("Nabin", "20", "1");
   $obj->getData();
//    $obj = new persons();
//    echo "<br>";
//    $obj->putInput("Nabin", '25');
//    $obj->getData();

   ?>