<!-- How do you define an Array in PHP? 
 write a PHP script to create a multidimensional array name Product that will contain pcode, pname. and price. 
 Initialize the array with at least three instances. Also, Write an HTML script to display the initialized values of the array in an HTML Table. -->


 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Table</title>
 </head>
 <body>
    <h2>Product Details</h2>
    <?php
    // Multidimensional array 
    $product = array(
        array("pcode"=>"P101", "pname"=>"Laptop", "price"=>70000),
        array("pcode"=>"P102", "pname"=>"Mobile", "price"=>30000),
        array("pcode"=>"P103", "pname"=>"Tablet", "price"=>20000),
    );
    ?>
    <table border ="1">
        <tr>
            <th>Product Code</th>
            <th>Product Name</th>
            <th>Price</th>
        </tr>

        <?php
        foreach($product as $item){
            echo "<tr>";
            echo "<td>".$item["pcode"]."</td>";
            echo "<td>".$item["pname"]."</td>";
            echo "<td>".$item["price"]."</td>";
            echo "</tr>";
        }
        ?>
    </table>
 </body>
 </html>


<!-- That i have done -->
 <?php
 echo "<h2>That i have done</h2>";
 $product = array(
    "pcode"=>array(101,102,103),
    "pname"=>array("books","copies", "pen"),
    "price"=>array(200,300,100)
 );
 ?> 

 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
 </head>
 <body>
    <h2>Array values</h2>
    <?php
    echo "<table border = 1>
    <tr>
    <th>Pcode</th>
    <th>Pname</th>
    <th>Price</th>
    </tr>";
    for($i = 0; $i<3; $i++){
    echo "<tr>
    <td>".$product["pcode"][$i]."</td>
    <td>".$product["pname"][$i]."</td>
    <td>".$product["price"][$i]."</td>
    </tr>";
    }
    echo "</table>
    ";
    ?>
 </body>
 </html>

<!-- also allowed  -->
<!-- $student = [
    "name" => "Nabin",
    "marks" => [80, 75, 90]
]; -->

<!-- $student = array(
    "name" => "Nabin",
    "marks" => array(80, 75, 90)
); -->
<!-- display  -->
<!-- echo $student["name"];        // Nabin
echo $student["marks"][1];    // 75 -->

<!-- or  -->
<!-- student->name is wrong this is only allowed for object  -->
  <!-- student.name   // ✅ (JavaScript) only in javascript  -->



  <?php
//   indexed array
echo "<br>";
   $fruits = array("apple", "banana", "mango");
   echo $fruits[0];

   echo "<br>";
   foreach($fruits as $key){ //key gives value here
    echo $key." ";
   }

   echo "<br>";
   foreach($fruits as $key => $val){ //key gives index here
   echo "Index:".$key." Name: ".$val."<br>"; 
   }

//    associative array 
echo "<br>";
$student = array(
    "name"=>"Nabin",
    "age"=> 25
);
echo $student["name"];


// multidimensional array  also associative if => arrives
echo "<br>";
$student = array(
    array("name"=> "nabin", "age"=>25),
    array("name"=>"kishan", "age"=>28)
);
echo $student[0]["name"];

// same way 
echo "<br>";
$class = [
    ["name"=> "hari", "age"=>25],
    ["name"=>"shyam", "age"=>28]
];
echo $class[0]["name"];
echo "<br>";
foreach($class as $key){ // this key is an value of current array but cannot prine $ key 
    echo $key["name"];
}


//  multidimensional associative array 
$student = array(
    "student1" => array("name"=> "Nabin", "age"=>25),
    "student2" => array("name"=> "Hari", "age"=>28),
    // "college" => "bhairahawa"
);
echo"<br>";
echo $student["student1"]["name"];
echo"<br>";


foreach($student as $key){ //this gives the value of current array(value inside index $val["name"])
echo $key["name"];
}

echo "<br>";
foreach($student as $key => $val){ //key give index  val give value
echo $key; // this key is used to print only index not value inside index
echo $val["name"]; //this val is used to print the value inside index not index
echo "<br>";
}
?>