<?php
if(!empty(($_POST['name']))) $name=$_POST['name'];
else $name="(Not Entered)";
    
echo<<<_END
<html>
<head>
    <title> Form Test</title>
</head>
<body>
Your name:$name <br>
<form method="post" action="su.php">
What is your name ?
<input type="text" name="name" value="suryans">
<br>
<textarea name="name" cols="5" rows="5" wrap="hard"></textarea>
<br>
WHAT IS YOUR AGE :
<br>
18-20 <input type="radio" name="time" value="1">
<br>
20-40 <input type="radio" name="time" value="2" checked="checked">
<br>
40-60<input type="radio" name="time" value="3">
<br>
WHAT ARE YOU READING ?
<br>
<select name="c" size="1" >
<option value="Btech"> Btech </option>
<option value="Mtech"> Mtech </option>
<option value="PHD"> PHP </option>
<option value="MBBS" selected> MBBS </option>
<option value="MSC"> MSC </option>
</select>
<br>
What is choice of university for higher studies ?
<br>
IIT<input type="checkbox" name="uni[]" value="IIT">
<br>
NIT <input type="checkbox" name="uni[]" value="NIT">
<br>
IISER <input type="checkbox" name="uni[]" value="IISER">
<br>
NISER <input type="checkbox" name="uni[]" value="NISER">
<br>
PRIVATE <input type="checkbox" name="uni[]" value="PRIVATE">
<br>
<input type="image" name="submit" src="OIP (5).webp">

</form>
</body>
</html>
_END;
?>