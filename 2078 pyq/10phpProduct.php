
<!-- How can you define function in PHP?
  Create a function that will take two integers as argument and will return product of them. -->
<?php
// Function definition
function multiply($a, $b) {
    $product = $a * $b;
    return $product; // return the result
}

// Function call
$num1 = 5;
$num2 = 7;
$result = multiply($num1, $num2);

echo "The product of $num1 and $num2 is: $result";
?>