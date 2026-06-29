<?php
$conn = mysqli_connect("localhost", "root", "", "college");
if(!$conn){
    die("Connection failed". mysqli_connect_error());
}else{
    // echo "Connection success";
}


// insert data 
if(isset($_POST['data'])){
    $data = $_POST['data'];
    $sql = "insert into todoapp (task, is_completed) values
    ('$data', '0')";
    $result = mysqli_query($conn, $sql);
    if($result){
        echo "Data inserted successfully";
    }else{
        echo "error has occured";
    }
}

if(isset($_POST['fetch'])){
    $sql = "select * from todoapp";
    $result = mysqli_query($conn, $sql);

    $data = [];
    if(mysqli_num_rows($result)>0){
        while($row = mysqli_fetch_assoc($result)){
            $data [] = [
                "id"=>$row['id'],
                 "task"=>$row['task'],
                 "is_completed"=>$row['is_completed']
            ];
        }
    }
    echo json_encode($data);
}

// for delete 
// if(isset($_POST['id'])){
if(isset($_POST['deleteThis'])){
    $id = $_POST['id'];
    $sql = "delete from todoapp where id = '$id'";
    $result = mysqli_query($conn, $sql);
    if($result){
    echo "DELETED";
    }else{
        echo "Not Deleted";
    }
}

// editedData 
if(isset($_POST['editedText'])){
    $id = $_POST['id'];
    $editedText = $_POST['editedText']; 
    // echo "<br>";
    // echo $_POST['id'];
    $sql = "update todoapp set task = '$editedText' where id = '$id'";
    $result = mysqli_query($conn, $sql);
    if($result){
        echo "Data edited successfully!";
    }else{
        echo "Data has not edited";
    }
}
// for checkbox 
if(isset($_POST['checkboxTick'])){
    if($_POST['checkboxTick'] == "tick"){
        // echo "TICK HAS ARRIVED";
        $id = $_POST['id'];
        $sql = "update todoapp set is_completed = '1' where id = '$id'";
        $result = mysqli_query($conn, $sql);
        if($result){
            echo "Tick ";
        }
        else{
            echo "not working";
        }
    }else{
        $id = $_POST['id'];
        $sql = "update todoapp set is_completed = '0' where id = '$id'";
        $result = mysqli_query($conn, $sql);
        if($result){
            echo "Un Tick";
        }
        else{
            echo "not working";
        }
    }
}
?>