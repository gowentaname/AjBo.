<?php
// รับข้อมูลที่ส่งมาจาก HTTP request
$y = json_decode(file_get_contents("php://input"));

// ข้อมูลการเชื่อมต่อฐานข้อมูล
$servername = "localhost";
$username = "ชื่อผู้ใช้งานฐานข้อมูล";
$password = "รหัสผ่าน";
$dbname = "65020362";

// สร้างการเชื่อมต่อฐานข้อมูล
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("การเชื่อมต่อล้มเหลว: " . $conn->connect_error);
}

// สร้างคำสั่ง SQL สำหรับค้นหาข้อมูล
$sql_cmd = "SELECT * FROM `type_product` WHERE `T_Name` LIKE '%{$y->nah}%';";

// ส่งคำสั่ง SQL ไปยังฐานข้อมูล
$sql_result = $conn->query($sql_cmd);

$export = array();
while ($rec = $sql_result->fetch_assoc()) {
    $export[] = $rec;
}

// ส่งผลลัพธ์กลับเป็น JSON
echo json_encode($export);

// ปิดการเชื่อมต่อฐานข้อมูล
$conn->close();
?>
