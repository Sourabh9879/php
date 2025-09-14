<?php


/**
 * Demonstrates different types of loops in PHP.
 * 
 * while loop:
 * - Initializes a variable $i to 1.
 * - Continues to execute the block of code as long as $i is less than 6.
 * - Increments $i by 1 in each iteration.
 * 
 * do-while loop:
 * - Initializes a variable $j to 1.
 * - Executes the block of code at least once and then continues to execute it as long as $j is less than 6.
 * - Increments $j by 1 in each iteration.
 * 
 * for loop:
 * - Initializes a variable $k to 1.
 * - Continues to execute the block of code as long as $k is less than 6.
 * - Increments $k by 1 in each iteration.
 * 
 * foreach loop:
 * - Iterates over each element in the array $array.
 * - Assigns the current element to the variable $value in each iteration.
 * - Executes the block of code for each element in the array.
 */

// while loop
$i = 1;
while ($i < 6) {
  echo $i;
  $i++;
}
// do-while loop
$j = 1;
do {
    echo $j;
    $j++;
} while ($j < 6);

// for loop
for ($k = 1; $k < 6; $k++) {
    echo $k;
}

// foreach loop
$colors = array("red", "green", "blue", "yellow");

foreach ($colors as $x) {
  echo "$x <br>";
}
?>