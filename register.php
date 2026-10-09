<?php
include("db/connection.php");

if(isset($_POST['register']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO users(name,email,password)
              VALUES('$name','$email','$hashed_password')";

    if(mysqli_query($conn,$query))
    {
        echo "Registration Successful";
    }
    else
    {
        echo "Error";
    }
}
?>
<?php include("includes/header.php"); ?>

<div class="container">

<div class="row justify-content-center align-items-center"
style="min-height:80vh;">

<div class="col-md-6">

<div class="card shadow-lg border-0 rounded-4">

<div class="card-body p-5">

<h2 class="text-center text-success mb-4">

User Registration

</h2>

<form method="POST">

<div class="mb-3">

<label>Name</label>

<input
type="text"
name="name"
class="form-control form-control-lg"
placeholder="Enter Name"
required>

</div>



<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control form-control-lg"
placeholder="Enter Email"
required>

</div>



<div class="mb-4">

<label>Password</label>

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
name="register"
class="btn btn-success btn-lg">

Register

</button>

</div>

</form>

<div class="text-center mt-4">

Already have account?

<a href="login.php">

Login Here

</a>

</div>

</div>

</div>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>
<?php include("includes/header.php"); ?>

<div class="container mt-5">

<div class="row g-4">

<div class="col-md-4">

<div class="card shadow text-center p-4">

<h3 class="text-primary">

Vote Now

</h3>

<p>

Cast your vote securely.

</p>

<a href="vote.php"
class="btn btn-primary">

Go To Voting

</a>

</div>

</div>



<div class="col-md-4">

<div class="card shadow text-center p-4">

<h3 class="text-success">

Results

</h3>

<p>

View election results.

</p>

<a href="result.php"
class="btn btn-success">

View Results

</a>

</div>

</div>



<div class="col-md-4">

<div class="card shadow text-center p-4">

<h3 class="text-danger">

Logout

</h3>

<p>

Exit your account safely.

</p>

<a href="logout.php"
class="btn btn-danger">

Logout

</a>

</div>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>