<!-- Write a PHP program to create a form.
  Create an insertdb() method to insert the form vlaues
   into a database table and display() 
   to display the database table value. -->
<?php
$conn = mysqli_connect("localhost", "root", "","college");
if(!$conn){
    die("Connection failed:". mysqli_connect_error());
}
// not needed 
else{
    echo "connection success";
}
function insertdb($conn, $name, $age){
    $sql = "insert into 2080students (name, age) values
    ('$name', '$age')";
    $result = mysqli_query($conn, $sql);
    if($result){
        echo "Data inserted successfully";
    }
    else{
        echo mysqli_error($conn);
    }
}

function displaydb($conn){
    $sql = "select * from 2080students";
    $result = mysqli_query($conn, $sql);
    echo "<h2>Studet List</h2>";
    if(mysqli_num_rows($result)>0){
        echo "<table border='1'>";
        echo "<tr>
        <th>Name</th>
        <th>Age</th>
        </tr>";
        while($row = mysqli_fetch_assoc($result)){
            echo "<tr>
            <td>".$row['name']."</td>
            <td>".$row['age']."</td>
            </tr>";
        }
        echo "</table>";

    }else{
        echo "No records found";
    }
}


if($_SERVER['REQUEST_METHOD']=="POST"){
    $name = $_POST['name'];
    $age = $_POST['age'];

    insertdb($conn, $name, $age);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudentForm</title>
</head>
<body>
    <h2>Student Registration Form</h2>
    <form action="" method="POST">
        <label for="name">Name:</label>
        <input type="text" name="name" id="name" ><br><br>
        <label for="age">Age:</label>
        <input type="text" name="age" id="age" ><br><br>

        <input type="submit" name="submit">
    </form>
    <?php
    displaydb($conn);
    ?>
    

</body>
</html>

