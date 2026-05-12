<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>Registration Form</h2>

<form action="register_process.php" method="POST">

    Matric:
    <input type="text" name="matric"><br><br>

    Name:
    <input type="text" name="name"><br><br>

    Password:
    <input type="password" name="password"><br><br>

    Access Level:
    <select name="accessLevel">
        <option>Admin</option>
        <option>User</option>
    </select>

    <br><br>

    <button type="submit">Register</button>

</form>

</body>
</html>