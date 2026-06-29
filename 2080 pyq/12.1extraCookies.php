<!-- How can you handle cookies in PHP? -->

<?php
echo "<h2>Cookie Handling in PHP</h2>";

// Setting cookie
setcookie("user", "Nabin", time()+3600);

// Displaying cookie
if(isset($_COOKIE['user']))
{
    echo "Cookie Value: " . $_COOKIE['user'];
}
else
{
    echo "Cookie is not set";
}

// Deleting cookie
setcookie("user", "", time()-3600);

echo "<br>Cookie deleted successfully";
?>