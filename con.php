<?php
$con=mysqli_connect('localhost','root','mysql','studman');
if($con){
    echo"we are connected";
}
else{
    echo"no??";
}
?>