<?php
$a = fopen("hello.txt",'w');
$b = "hello world";
fwrite($a,$b);
readfile($a);
?>