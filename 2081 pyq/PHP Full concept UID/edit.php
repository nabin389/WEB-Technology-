
<?php
$conn = mysqli_connect("localhost", "root", "", "college");

if(!$conn){
    die("Connection failed: " .mysqli_connect_error());
}
else{
    echo "no error has occured <br>";
}


$id = $_GET['id'];
    // echo "<br>". $_GET['id'];
    // echo "<br>";
$sql = "select * from 2080students where id = '$id'";
// echo $sql;
$result = mysqli_query($conn, $sql);
// print_r($result);
if(mysqli_num_rows($result)){
    while($row = mysqli_fetch_assoc($result)){
        // echo $row['name'];
        // echo $row['age'];
        
?>
<form action="update.php?id=<?php echo $id?>" method = "post">
<!-- <form action="update.php" method = "post" id = ".$row['id']."> -->
    Name: <input type="text" name = "name" value = "<?php echo $row['name']?>">
    Age: <input type="number" name = "age" value = "<?php echo $row['age']?>">
    <input type="submit" name="" id="" value = "Ok">
</form>

<?php
    }
}

mysqli_close($conn);
?>