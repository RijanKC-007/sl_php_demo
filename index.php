<?php
$title = "DAV College";
$address = "Lalitpur, Nepal";
$email = "contact@davnepal.edu.np";
$contact = "+977-51-520345";
$website = "www.davnepal.edu.np";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
$username = "guest";
if($username == "admin"){
echo "Welcome to the first PHP Session of SL - BCA";
echo "<h1>Hello World! </h1>";
echo "<a href='https://localhost/sl_PHP_demo/index.php?user=$username' target='_blank'>Visit our Website</a><br>";
echo "$address<br>";
echo "$email<br>";
echo "$contact<br>";
echo "$website<br>";
}else if($username == "guest"){
    echo"Hello, guest<br>";
}

?>
</body>
</html>

