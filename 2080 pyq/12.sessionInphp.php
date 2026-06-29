<!-- 12
How can you handle session in PHP? -->

<?php
echo "<h2>This is the use of session in php</h2>";
session_start();
$_SESSION['user'] = "Nabin";
echo $_SESSION['user'];
    session_unset();
    session_destroy();
    echo "<br>";
    echo "session destroyed";


?>