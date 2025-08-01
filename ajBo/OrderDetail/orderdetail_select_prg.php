<?php
$y = json_decode( file_get_contents('php://input') );
$sql_cmd ="SELECT * FROM `orderdetail` WHERE `OrderDetail_ID` LIKE '%{$y->nah}%';";
$conn = new mysqli("localhost", 'root', "", '65020362');
$sql_result = $conn->query($sql_cmd);

$export = array();
while($rec = $sql_result->fetch_assoc()  ){
    $export[] =$rec; 
}
echo json_encode($export);
$conn->close();
?>