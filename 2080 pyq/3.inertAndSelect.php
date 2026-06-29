<!--2080  3. Write a server side script in PHP to illustrate inserting and selecting
value to and from database table. Create required connection using your 
own assumptions. -->

<!-- CREATE DATABASE college;

USE college;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50),
    age INT
); -->

<?php
$conn = mysqli_connect("localhost", "root", "", "college");
if(!$conn){
    die("Connection failed". mysqli_connect_error());
}else{
    echo "Connection success";
}

$name = "ram";
$email = "xyz@gmail.com";
$sql = "insert into student (name, email) VALUES
('$name', '$email')";
$result = mysqli_query($conn, $sql);
if($result){
    echo "<br>Data inserted successfully";
}else{
    echo "<br>Error occured";
}

echo "<br>";
$sql = "select * from student";
$result = mysqli_query($conn, $sql);
if(mysqli_num_rows($result)>0){
    while($row = mysqli_fetch_assoc($result)){
        echo "Name: ".$row['name']. " ";
        echo "Email: ".$row['email']. " <br>";
    }
}else{
    echo "Error";
}

mysqli_close($conn);
?>

















<!-- this is not for this question no need to use form  -->
<?php
$conn = mysqli_connect("localhost", "root", "", "college");

if(!$conn){
    die("Connection failed: " .mysqli_connect_error());
}
else{
    echo "no error has occured <br>";
}

// inserting data into database 
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $age = $_POST['age'];

    // INSERT INTO `2080students` (`id`, `name`, `age`) VALUES (NULL, NULL, NULL), (NULL, 'naibn', '20');
    $sql = "insert into 2080students (name, age) values
    ('$name', '$age')";
    echo $sql;

    $result = mysqli_query($conn, $sql);
    if($result){
        echo "<br>Inserted successfully <br>";
    }

    
}

$sql = "select * from 2080students";
echo $sql;
    $result = mysqli_query($conn, $sql);
// echo $result; this create errors 
// print_r($result);
if(mysqli_num_rows($result) > 0){  //this is optional
while($row = mysqli_fetch_assoc($result)){
    echo "Name:".$row['name']."<br>".
    "Age:".$row['age']."<br>";
    echo "<br>";
}
}
else{
    echo "<br>No records found<br>";
}

// mysqli_close($conn);
?>

<form action="" method = "POST">
    name: <input type="text" name = "name"><br><br>
    age: <input type="number" name = "age"><br><br>
    <input type="submit" name = "submit" value = "insert">

    <h2>Students Records:</h2>
</form>

