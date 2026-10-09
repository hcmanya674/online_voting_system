<?php

session_start();

if(!isset($_SESSION['admin_id']))
{
    header("Location: admin_login.php");
}

?>
<?php

include("../db/connection.php");

$total_users_query =
mysqli_query($conn,
"SELECT COUNT(*) AS total_users
 FROM users");

$total_users =
mysqli_fetch_assoc($total_users_query);

$total_candidates_query =
mysqli_query($conn,
"SELECT COUNT(*) AS total_candidates
 FROM candidates");

$total_candidates =
mysqli_fetch_assoc($total_candidates_query);

$total_votes_query =
mysqli_query($conn,
"SELECT COUNT(*) AS total_votes
 FROM votes");

$total_votes =
mysqli_fetch_assoc($total_votes_query);

$total_elections_query =
mysqli_query($conn,
"SELECT COUNT(*) AS total_elections
 FROM elections");

$total_elections =
mysqli_fetch_assoc($total_elections_query);

?>

<!DOCTYPE html>
<html>
<head>
<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">
<title>Admin Dashboard</title>

<style>

body{
    font-family: Arial;
    background:#f4f4f4;
    margin:0;
    padding:0;
}

.header{
    background:#007bff;
    color:white;
    padding:20px;
    text-align:center;
}

.container{
    width:90%;
    margin:auto;
    margin-top:30px;
}

.cards{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
}

.card{
    background:white;
    padding:20px;
    flex:1;
    min-width:200px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
    text-align:center;
}

.card h2{
    margin:10px 0;
    color:#007bff;
}

.menu{
    margin-top:30px;
}

.menu a{
    display:inline-block;
    margin-right:15px;
    padding:12px 20px;
    background:#007bff;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

.menu a:hover{
    background:#0056b3;
}

</style>

</head>
<body>

<div class="header">

<h1>Admin Dashboard</h1>

</div>

<div class="container">

<div class="cards">

<div class="card">

<h3>Total Users</h3>

<h2>
<?php echo $total_users['total_users']; ?>
</h2>

</div>

<div class="card">

<h3>Total Candidates</h3>

<h2>
<?php echo $total_candidates['total_candidates']; ?>
</h2>

</div>

<div class="card">

<h3>Total Votes</h3>

<h2>
<?php echo $total_votes['total_votes']; ?>
</h2>

</div>

<div class="card">

<h3>Total Elections</h3>

<h2>
<?php echo $total_elections['total_elections']; ?>
</h2>

</div>

</div>

<div class="menu">

<a href="create_election.php">
Create Election
</a>

<a href="add_candidate.php">
Add Candidate
</a>

<a href="../result.php">
View Results
</a>

<a href="view_logs.php">
View Audit Logs
</a>

<a href="manage_elections.php">
Manage Elections
</a>

<a href="admin_logout.php">
Logout
</a>
</div>

</div>
<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>
</body>
</html>