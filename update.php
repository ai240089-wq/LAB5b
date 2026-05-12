<?php

session_start();

include 'db.php';

/* Prevent access without login */
if(!isset($_SESSION['matric'])){
    header("Location: login.php");
}

/* Get user id from URL */
$id = $_GET['id'];

/* UPDATE PROCESS */
if(isset($_POST['update'])){

    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $password = $_POST['password'];
    $accessLevel = $_POST['accessLevel'];

    $sql = "UPDATE users
            SET matric='$matric',
                name='$name',
                password='$password',
                accessLevel='$accessLevel'
            WHERE id='$id'";

    mysqli_query($conn, $sql);

    header("Location: dashboard.php");
}

/* GET EXISTING USER DATA */
$sql = "SELECT * FROM users WHERE id='$id'";

$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Update User</title>

    <style>

        body{
            font-family: Arial;
            margin: 30px;
        }

        input, select{
            width: 250px;
            padding: 8px;
        }

        button{
            padding: 10px 20px;
        }

    </style>

</head>
<body>

<h2>Update User</h2>

<form method="POST">

    Matric:<br>
    <input type="text"
           name="matric"
           value="<?php echo $row['matric']; ?>"
           required>

    <br><br>

    Name:<br>
    <input type="text"
           name="name"
           value="<?php echo $row['name']; ?>"
           required>

    <br><br>

    Password:<br>
    <input type="text"
           name="password"
           value="<?php echo $row['password']; ?>"
           required>

    <br><br>

    Access Level:<br>

    <select name="accessLevel">

        <option value="Admin"
        <?php
        if($row['accessLevel']=="Admin"){
            echo "selected";
        }
        ?>>
        Admin
        </option>

        <option value="User"
        <?php
        if($row['accessLevel']=="User"){
            echo "selected";
        }
        ?>>
        User
        </option>

    </select>

    <br><br>

    <button type="submit" name="update">
        Update User
    </button>

</form>

<br>

<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>