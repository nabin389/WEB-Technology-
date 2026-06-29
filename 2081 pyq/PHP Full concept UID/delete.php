<?php
$conn = mysqli_connect("localhost", "root", "", "college");
if(!$conn){
    echo "error:".mysqli_connect_error();
}
else{
    echo "<br>Connected to database successfully!<br>";
}

// echo $_GET['id'];
$id = $_GET['id'];
$sql = "delete from 2080students where id = '$id'";
$result = mysqli_query($conn, $sql);
if($result){
    echo "Record deleted successfully!<br>";
}
else{
    echo "error:". mysqli_error($conn);
}

mysqli_close($conn);
  header("Location:practiceeverythingneededfrombook.php"); // replace with your filename
    exit();
?>