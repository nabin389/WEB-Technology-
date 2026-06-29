<?php
$conn = mysqli_connect("localhost", "root", "", "college");
if(!$conn){
    echo "Error arises: ".mysqli_connect_error();
}
else{
    echo "<br>Connected to database successfully!<br>";
}

$id = $_GET['id'];
$name = $_POST['name'];
$age = $_POST['age'];


$sql = "update 2080students set name = '$name', age = '$age' where id = '$id'";
// echo $sql;
$result = mysqli_query($conn, $sql);
if($result){
    echo "<br>Updated successfully!<br>";
}
else{
    echo "error:".mysqli_error($conn);
}

mysqli_close($conn);
 header("Location:practiceeverythingneededfrombook.php"); // replace with your filename
    exit();
?>