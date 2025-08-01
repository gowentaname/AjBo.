<?php
$y = json_decode( file_get_contents('php://input') );

$sql_cmd ="INSERT INTO `orderdetail` (`OrderDetail_ID`,`Order_ID`,`Product_ID`,`Quantity`) 
           VALUES ('{$y->w}', '{$y->t}','{$y->y}','{$y->u}');";

$conn = new mysqli("localhost", 'root', "", '65020362');
$sql_result = $conn->query($sql_cmd);

if($sql_result){
  echo json_encode(1);
}else{
  echo json_encode(0);
}
  
  $conn->close();
?>

