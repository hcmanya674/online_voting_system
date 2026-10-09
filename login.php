<?php

session_start();

include("db/connection.php");

if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users
              WHERE email='$email'";

    $result = mysqli_query($conn,$query);

    if(mysqli_num_rows($result)>0)
    {
        $user = mysqli_fetch_assoc($result);

        if(password_verify($password,$user['password']))
        {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name'] = $user['name'];
            $user_id = $user['user_id'];

            mysqli_query(
            $conn,

            "INSERT INTO audit_logs(
            user_type,
            user_id,
            action_performed
           )

           VALUES(
           'voter',
           '$user_id',
           'User Logged In'
         )"
        );
            header("Location: dashboard.php");
        }
        else
        {
            echo "Wrong Password";
        }
    }
    else
    {
        echo "User Not Found";
    }
}

?>
<?php include("includes/header.php"); ?>

<div class="container">

<div class="row justify-content-center align-items-center"
style="min-height:80vh;">

<div class="col-md-5">

<div class="card shadow-lg border-0 rounded-4">

<div class="card-body p-5">

<h2 class="text-center mb-4 text-primary">

User Login

</h2>

<form method="POST">

<div class="mb-3">

<label class="form-label">

Email

</label>

<input
type="email"
name="email"
class="form-control form-control-lg"
placeholder="Enter Email"
required>

</div>



<div class="mb-4">

<label class="form-label">

Password

</label>

<input
type="password"
name="password"
class="form-control form-control-lg"
placeholder="Enter Password"
required>

</div>



<div class="d-grid">

<button
type="submit"
name="login"
class="btn btn-primary btn-lg">

Login

</button>

</div>

</form>



<div class="text-center mt-4">

<p>

Don't have an account?

<a href="register.php">

Register Here

</a>

</p>

</div>

</div>

</div>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>
<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1">

<title>Online Voting System</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{

background: linear-gradient(
135deg,
#e3f2fd,
#ffffff
);

font-family: Arial, sans-serif;

}

.navbar{

box-shadow:0 2px 10px rgba(0,0,0,0.1);

}

.card{

border:none;

}

</style>

</head>

<body>



<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand fw-bold"
href="#">

Online Voting System

</a>

</div>

</nav>