<?php

session_start();

include 'db.php';

$matric = $_POST['matric'];
$password = $_POST['password'];

$sql = "SELECT * FROM users
WHERE matric='$matric'
AND password='$password'";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){

    $_SESSION['matric'] = $matric;

    header("Location: dashboard.php");

} else {

    echo "Login Failed";

}

?>