<?php

session_start();

include("../db/connection.php");

if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query =
    "SELECT * FROM admins
     WHERE email=?";

    $stmt = $conn->prepare($query);

    $stmt->bind_param("s",$email);

    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows > 0)
    {
        $admin = $result->fetch_assoc();

        if(password_verify(
            $password,
            $admin['password']
        ))
        {
            $_SESSION['admin_id']
            = $admin['admin_id'];

            $_SESSION['admin_name']
            = $admin['admin_name'];

            header(
            "Location: admin_dashboard.php"
            );
        }
        else
        {
            echo "Wrong Password";
        }
    }
    else
    {
        echo "Admin Not Found";
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Login</title>

<style>

body{
    font-family:Arial;
    background:#f4f4f4;
}

.container{
    width:350px;
    margin:100px auto;
    background:white;
    padding:30px;
    border-radius:10px;
}

input{
    width:100%;
    padding:10px;
    margin-bottom:15px;
}

button{
    width:100%;
    padding:10px;
    background:#007bff;
    color:white;
    border:none;
}

</style>

</head>
<body>

<div class="container">

<h2>Admin Login</h2>

<form method="POST">

<input type="email"
       name="email"
       placeholder="Enter Email"
       required>

<input type="password"
       name="password"
       placeholder="Enter Password"
       required>

<button type="submit"
        name="login">

Login

</button>

</form>

</div>
<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>