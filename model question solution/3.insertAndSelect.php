
<!--3 Write a PHP program to insert and select value 
 to and from database. -->
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "college";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if(!$conn){
    die("Connection failed:" .mysqli_connect_error());
}else{
    echo "Connection success";
}

// now insert data 
$usernameToInsert = "JohnDoe";
$emailToInsert = "john@example.com";
$sql = "insert into student (name, email) values
('$usernameToInsert', '$emailToInsert')";


$result = mysqli_query($conn, $sql);
if($result){
    echo "Record Inserted successfully. <br>";
}else{
    echo "Error inserting record:".mysqli_error($conn);
}

// select data 
$sql = "select * from student";
$result = mysqli_query($conn, $sql);
if(mysqli_num_rows($result)>0){
    echo "<h2>Student Records:</h2>";
    while($row = mysqli_fetch_assoc($result)){
        echo "Name: ".$row['name']. "<br>";
        echo "email: ". $row['email']. "<br>";
    }
}else{
    echo "No records found";
}
mysqli_close($conn);
?>