<?php
//$x = file_get_contents('php://input');
//$y = json_decode($x);
//$id =  $y->w;
//$name= $y->t;
///$sql_cmd = "INSERT INTO type_product (T_ID, T_Name) 
            //VALUES ('{$id}', '{$name}');";
//    if ($conn->query($sql_cmd) === TRUE) {
//      echo "New record created successfully";
//   } else {
//     echo "Error: " . $sql_cmd . "<br>" . $conn->error;
//   }

$y = json_decode(file_get_contents('php://input'));

$sql_cmd = "INSERT INTO type_product (T_ID, T_Name) 
            VALUES ('{$y->w}', '{$y->t}');";

$conn = new mysqli("localhost", 'root', "", '65020362');
$sql_result = $conn->query($sql_cmd);

if($sql_result){
  echo json_encode(1); 
}else {
  echo json_encode(0); 
}

  $conn->close();
?>
