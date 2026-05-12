<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <style>

        body{
            font-family: Arial;
            margin: 30px;
        }

        table{
            border-collapse: collapse;
            width: 70%;
        }

        th, td{
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }

        th{
            background-color: lightgray;
        }

        a{
            text-decoration: none;
            padding: 5px 10px;
        }

    </style>

</head>
<body>

<?php

session_start();

include 'db.php';

/* Session checking */
if(!isset($_SESSION['matric'])){
    header("Location: login.php");
}

/* Select all users */
$sql = "SELECT * FROM users";

$result = mysqli_query($conn, $sql);

?>

<h2>User Dashboard</h2>

<table>

<tr>
    <th>Matric</th>
    <th>Name</th>
    <th>Access Level</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

    <td><?php echo $row['matric']; ?></td>

    <td><?php echo $row['name']; ?></td>

    <td><?php echo $row['accessLevel']; ?></td>

    <td>

        <a href="update.php?id=<?php echo $row['id']; ?>">
            Update
        </a>

        |

        <a href="delete.php?id=<?php echo $row['id']; ?>"
        onclick="return confirm('Are you sure you want to delete this user?')">
            Delete
        </a>

    </td>

</tr>

<?php } ?>

</table>

<br><br>

<a href="logout.php">Logout</a>

</body>
</html>