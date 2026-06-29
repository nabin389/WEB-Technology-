<?php
$words = array("PHP", "is", "a", "server-side", "scripting", "language.");
// print_r($words);

echo "<br>";
$sentence = "";
foreach($words as $key){
    $sentence = $sentence . $key. " ";
}
echo $sentence;
// echco $sentence;

// or 
echo "<br>";
echo implode(" ", $words);
echo "<br>";

// or 
$sentence = "";
for($i = 0; $i<count($words); $i++){
    $sentence = $sentence . $words[$i]. " ";
}
echo $sentence;
?>

<!-- extra out of topic  -->
 <?php
// First array
$array1 = array("PHP", "Java");

// Second array
$array2 = array("Python", "C++");

// Concatenate two arrays
$result = array_merge($array1, $array2);

// Display the new array
print_r($result);
?>