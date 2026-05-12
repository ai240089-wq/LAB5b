<?php

include 'db.php';

$matric = $_POST['matric'];
$name = $_POST['name'];
$password = $_POST['password'];
$accessLevel = $_POST['accessLevel'];

$sql = "INSERT INTO users(matric,name,password,accessLevel)
VALUES('$matric','$name','$password','$accessLevel')";

mysqli_query($conn, $sql);

echo "Registration Successful";

?>