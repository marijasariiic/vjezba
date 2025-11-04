<?php
//dvodimenzionalni
//prvi
$niz = [
    [3, 5, 2],
    [7, 1, 6],
    [4, 9, 8]
];

foreach($niz as $red){
    echo "najveci broj u redu  je " .max($red);
    echo "</br>";
}

//drugi
$niz = [
    [1, 2, 3, 4, 5],
    [6, 7, 8, 9, 10],
    [11, 12, 13, 14, 15],
    [16, 17, 18, 19, 20],
    [21, 22, 23, 24, 25]
];

for($i=0;$i < 5;$i++){
    echo $niz[$i][$i];
    echo "</br>";
}

//treci



?>