<?php
include "con.php";
$i="CREATE TABLE student(id INT PRIMARY KEY AUTO_INCREMENT,name VARCHAR(50) NOT NULL,email VARCHAR(100) UNIQUE,age INT,course VARCHAR(50))";
$R=mysqli_query($con,$i);
if($R){
    echo"sucess";
}