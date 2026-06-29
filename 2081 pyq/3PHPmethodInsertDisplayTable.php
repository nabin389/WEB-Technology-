<!-- Write a PHP program to create a form. 
 Create an insertdb() method to insert the form vlaues into a database table
  and display() to display the database table value. -->
  <?php
  $conn = mysqli_connect("localhost", "root", "", "college");
  if(!$conn){
    die("Connection Error:". mysqli_connect_error());
  } else{
    echo "<br>Connection Success.<br>";
  }

  // Creating Database 
  $sql = "create table phpForm2081Q3 (id int auto_increment primary key, name varchar(20), password varchar(20))";
  $result = mysqli_query($conn, $sql);
  if($result){
    echo "<br>Table Created.<br>";
  }

// Function to insert data
  function insertdb($conn, $name, $password){
        // global $conn; and for not using as a function parameter 
  }

// Function to display data
  function display($conn){
    // global $conn; then function display() only 
    $sql = "select * from phpForm2081Q3";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result)>0){
      echo "<h2>Displaying Data</h2>";
      echo "<table border = '1'>";
      echo "<tr>
      <th>Name</th>
      <th>Password</th>
      </tr>";

      while($row = mysqli_fetch_assoc($result)){
        echo "<tr>
        <td>".$row['name']."</td>
        <td>".$row['password']."</td>
        </tr>";
      }

      echo "</table>";
    }

  }

//   handling data 
// if(isset($_POST['submit'])){
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'];
    // echo "Name:". $name. "<br>";
    $password = $_POST['password'];

    if(!empty($name) && !empty($password)){
    insertdb($conn, $name, $password);
    }else{
      echo "Pleas fill in all fields!<br>";
    }
   
}


  ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Form</title>
</head>
<body>
    <h2>Insert User Data</h2>
    <form method = "POST">
        Name: <input type="text" name = "name"><br>
        Password: <input type="text" name = "password"><br>
        
        <input type="submit" value = "Submit">
    </form>
    <h2>OUTSIDE form tag</h2>
    <br>
    <?php
    display($conn);
    mysqli_close($conn);
    ?>
</body>
</html>

<!-- withoug global $conn is best approach  -->
<!-- one improvement i can do on this code by using global $conn; i have commented on code
 global $conn i have to write in every code if i use it  -->