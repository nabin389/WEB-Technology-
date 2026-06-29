<?php
if($_SERVER['REQUEST_METHOD'] == "POST"){
    if(empty($_POST["name"])){
        $nameErr = "Name required";
    } else{
        $name = $_POST['name'];
         $nameErr = "";
        // echo $name;
        // echo "<br>";
    }
    if(empty($_POST['email'])){
        $emailErr = "Email required";
    }else{
        $email = $_POST['email'];
        $emailErr = "";
        // echo $email;
        // echo "<br>";        
    }
}

?>


<form action="" method="POST">
    Name: <input type="text" name="name"><span><?php echo $nameErr;  ?></span><br><br>
    Email: <input type="text" name="email"><span><?php echo $emailErr; ?></span><br><br>

    <input type="submit" value="Submit" name="submit">
</form>

