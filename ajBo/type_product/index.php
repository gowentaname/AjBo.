<?php


$n = $_GET['a'];
$s = $_GET['b'];
$s = $_GET['c'];
$s = $_GET['d'];
$s = $_GET['e'];
$s = $_GET['f'];
$operator = $_GET['o']; // %2B %2F
$output = 0.00;

if($operator == "+"){
    $output = $n*10 + $s;

}elseif($operator == "-"){
    $output = $n - $s;
}elseif($operator == "*"){
    $output = $n * $s;
}elseif($operator == "/"){
    $output = $n / $s;
}else{}
echo $output;

?>