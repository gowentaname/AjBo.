<?php
$y = json_decode( file_get_contents('php://input') );

$sql_cmd ="INSERT INTO `orders` (`O_ID`,`C_ID`,`E_ID`,`O_Date`,`S_ID`) 
           VALUES ('{$y->w}', '{$y->t}','{$y->y}','{$y->u}','{$y->p}');";

$conn = new mysqli("localhost", 'root', "", '65020362');
$sql_result = $conn->query($sql_cmd);

if($sql_result){
  echo json_encode(1);
}else{
  echo json_encode(0);
}
  
  $conn->close();
?>

