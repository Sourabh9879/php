<?php
function Hello(){
    echo "Hello World!<br>";
}
Hello();


function Hi($a){
    echo "Hello $a";
}
Hi('John');

function Sum($a, $b){
    $c = $a + $b;
    return $c;
}

echo Sum(2, 3);
?>