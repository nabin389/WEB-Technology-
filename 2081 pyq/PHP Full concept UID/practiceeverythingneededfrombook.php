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
    die("Connection failed: " .mysqli_connect_error());
}
else{
    echo "no error has occured <br>";
}
?>

<form action="" method = "POST">
    name: <input type="text" name = "name"><br><br>
    age: <input type="number" name = "age"><br><br>
    <input type="submit" name = "submit" value = "insert">

    <h2>Students Records:</h2>
</form>

<?php
// inserting data into database 

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $age = $_POST['age'];

    $sql = "insert into 2080students (name, age) values
    ('$name', '$age')";

    $result = mysqli_query($conn, $sql);
    if($result){
        echo "<br>Inserted successfully <br>";
    }
    else{
        echo "<br>Data has not inserted<br>";
    }
    // header("Location:practiceeverythingneededfrombook.php"); // replace with your filename
    // exit();
}

?>

<!-- displaying data  -->
<?php
$sql = "select * from 2080students";
$result = mysqli_query($conn, $sql);
// print_r($result);
if(mysqli_num_rows($result)){
    echo "<table border = '1'>";
    echo "<tr><th>name</th><th>age</th></tr>";
    while($row = mysqli_fetch_assoc($result)){
        // echo "<br>".$row['id'];
        echo "<tr>
        <td>".$row['name']."</td>
        <td>".$row['age']."</td>
        <td><a href = 'edit.php?id=".$row['id']."'>Edit</a></td>
        <td><a href = 'delete.php?id=".$row['id']."'>Delete</a></td>
        </tr>";

    }
    echo "</table>";
}

mysqli_close($conn);
?>


