<!-- 12. How can you define array in PHP? 
Write a PHP function to create an array
 of type integer and print its elements. -->
<?php
function printArrayElements(){
    $numbers = array(10,20,30,40,50);
    echo "<br>Array elements are:<br>";
    foreach($numbers as $num){
        echo $num. "<br>";
    }
}

printArrayElements();
?>


<!-- from here concept of associative array  -->
<?php
$students = array(
    "name" => "Nabin",
    "age" => 20,
    "course" => "BSc CSIT"
);

echo $students["name"]."<br><br>";

foreach($students as $key){
    echo $key ."<br>";
}

echo "<br>";

foreach($students as $key => $value){
    echo $key .":".$value."<br>";
}
?>