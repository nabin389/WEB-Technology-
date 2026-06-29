<!-- How database connection is created in PHP? 
 Write a PHP program to create a form and 
 insert values in to the database table. 
 The form should contain at least two input fields. -->
<?php
$conn = mysqli_connect("localhost", "root", "", "college");
if(!$conn){
    die("connection failed:". mysqli_connect_error());
}else{
    echo "<br>Connection successfull<br>";
}

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];

    $sql = "insert into student (name, email) values
    ('$name', '$email')
    ";

    // or
    $result = mysqli_query($conn, $sql);
    if($result){
        echo "connected successfully";
    }
    
    if($conn->query($sql)){
    // if(mysqli_query($conn, $sql)){
        echo "<br>Data inserted successfully<br>";
    }
    else{
        echo "<br>Error:<br>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Student form</h2>
    <form action="" method="post">
        Name: <input type="text" name="name"><br>
        Email: <input type="text" name="email"><br>
        <input type="submit" name="submit" value="Submit">
    </form>
</body>
</html>