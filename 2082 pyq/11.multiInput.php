 <?php

// Database Connection
$conn = mysqli_connect("localhost", "root", "", "college");

// Check Connection
if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}else{
    echo "Connection Successful";
}
$sql = "insert into student(name, email) values 
('Gorge', 'xyz@gmail.com');";
$sql .= "insert into student(name, email) values 
('John', 'abc@gmail.com');";

$result = mysqli_multi_query($conn, $sql);
if($result){
    echo "<br>";
    echo "Data inserted successfully";
}else{
    echo "<br>";
    echo "Error ". mysqli_error($conn);
}
mysqli_close($conn);










// // SQL Query for Multiple Insertion
// $sql = "INSERT INTO students(name, age, faculty)
// VALUES
// ('Nabin', 21, 'BSc CSIT'),
// ('Ram', 22, 'BCA'),
// ('Hari', 20, 'BIT')";

// // Execute Query
// if(mysqli_query($conn, $sql)){
//     echo "Multiple records inserted successfully";
// }else{
//     echo "Error: ".mysqli_error($conn);
// }

// // Close Connection
// mysqli_close($conn);

?>