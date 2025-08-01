<?php
$y = json_decode( file_get_contents('php://input') );

$sql_cmd ="DELETE FROM `shippers` WHERE `ShipperID` = '{$y->pn}';" ;
$conn = new mysqli("localhost", 'root', "", '65020362');
$sql_result = $conn->query($sql_cmd);

if($sql_result){
    echo json_encode(1);
}else{
    echo json_encode(0);
}
    
$conn->close();
?>