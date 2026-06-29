<!-- Write a PHP program to create a form.
  Create an insertdb() method to insert the form vlaues
   into a database table and display() 
   to display the database table value. -->
<?php
$conn = mysqli_connect("localhost", "root", "","college");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// function to insert data into database 

function insertdb($conn, $name, $age){
    $sql = "insert into 2080students (name, age) values
    ('$name', '$age')"; 

    if(mysqli_query($conn, $sql)){
        echo "<p>Record inserted successfully!</p>";
    }
    else{
        echo "<p>Error recorc inserted:!".mysqli_error($conn)."</p>";
    }
}

function display($conn){
    $sql = "select * from 2080students";
    $result = mysqli_query($conn, $sql);
    if(mysqli_num_rows($result) > 0){
        echo "<h2>Students List</h2>";
        echo "<table border = '1'>";
        echo "<tr>
        <th>Name</th>
        <th>Age</th>
        </tr>";
        while($row = mysqli_fetch_assoc($result)){
            echo "<tr>
            <td>".$row['name']."</td>
            <td>".$row['age']."</td>
            </tr>";

            //   echo "<tr>
            //         <td>{$row['id']}</td>
            //         <td>{$row['name']}</td>
            //         <td>{$row['email']}</td>
            //       </tr>";
        }
        echo "</table>";
    }
    else{
        echo "<p>No records found.</p>";
    }
}

    // handle input 
    // if($_SERVER['REQUEST_METHOD'] == "POST"){

    // }
    if(isset($_POST['submit'])){
        $name = $_POST['name'];
        $age = $_POST['age'];
        insertdb($conn, $name, $age);
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Form - Procedural</title>
</head>
<body>
<h1>Student Registration Form (Procedural)</h1>
<form method="POST" action="">
    <label for="name">Name:</label><br>
    <input type="text" name="name" id="name" required><br><br>

    <label for="age">Age:</label><br>
    <input type="number" name="age" id="age" required><br><br>

    <input type="submit" name="submit" value="Submit">
</form>

<?php
display($conn);
mysqli_close($conn);
?>