<?php

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

include("includes/header.php");

?>



<div class="container mt-5">

<div class="text-center mb-5">

<h1 class="fw-bold text-primary">

Welcome,
<?php echo $_SESSION['name']; ?>

</h1>

<p class="text-muted">

Online Voting Dashboard

</p>

</div>



<div class="row g-4">



<!-- Vote Card -->

<div class="col-md-4">

<div class="card dashboard-card shadow-lg border-0 h-100">

<div class="card-body text-center p-5">

<div class="icon-circle bg-primary mb-4">

🗳️

</div>

<h3 class="mb-3">

Vote Now

</h3>

<p class="text-muted">

Cast your vote securely
for the active election.

</p>

<a href="vote.php"
class="btn btn-primary btn-lg">

Go To Voting

</a>

</div>

</div>

</div>



<!-- Results Card -->

<div class="col-md-4">

<div class="card dashboard-card shadow-lg border-0 h-100">

<div class="card-body text-center p-5">

<div class="icon-circle bg-success mb-4">

📊

</div>

<h3 class="mb-3">

Election Results

</h3>

<p class="text-muted">

View live election results
and vote counts.

</p>

<a href="result.php"
class="btn btn-success btn-lg">

View Results

</a>

</div>

</div>

</div>



<!-- Logout Card -->

<div class="col-md-4">

<div class="card dashboard-card shadow-lg border-0 h-100">

<div class="card-body text-center p-5">

<div class="icon-circle bg-danger mb-4">

🚪

</div>

<h3 class="mb-3">

Logout

</h3>

<p class="text-muted">

Securely logout from
your account.

</p>

<a href="logout.php"
class="btn btn-danger btn-lg">

Logout

</a>

</div>

</div>

</div>

</div>

</div>



<style>

.dashboard-card{

border-radius:20px;

transition:0.3s;

}

.dashboard-card:hover{

transform:translateY(-10px);

}

.icon-circle{

width:80px;

height:80px;

margin:auto;

border-radius:50%;

display:flex;

align-items:center;

justify-content:center;

font-size:35px;

color:white;

}

body{

background:
linear-gradient(
135deg,
#eef2ff,
#ffffff
);

}

</style>



<?php

include("includes/footer.php");

?>