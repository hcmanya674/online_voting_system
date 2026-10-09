<?php

session_start();

include("db/connection.php");


/* =========================
   CHECK LOGIN
========================= */

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];


/* =========================
   LOAD ACTIVE ELECTION
========================= */

$active_election_query = mysqli_query(

$conn,

"SELECT * FROM elections
WHERE status='active'
LIMIT 1"

);

if(mysqli_num_rows($active_election_query) == 0)
{
    die("No Active Election Right Now");
}

$active_election = mysqli_fetch_assoc(
$active_election_query
);

$election_id =
$active_election['election_id'];


/* =========================
   CHECK USER VOTED
========================= */

$check_vote = mysqli_query(

$conn,

"SELECT * FROM users
WHERE user_id='$user_id'"

);

$user = mysqli_fetch_assoc($check_vote);

$already_voted = false;

if($user['has_voted'])
{
    $already_voted = true;
}


/* =========================
   LOAD CANDIDATES
========================= */

$candidates = mysqli_query(

$conn,

"SELECT * FROM candidates
WHERE election_id='$election_id'"

);


/* =========================
   SUBMIT VOTE
========================= */

if(isset($_POST['vote']))
{

    $candidate_id =
    $_POST['candidate_id'];

    mysqli_begin_transaction($conn);

    try{

        /* INSERT VOTE */

        mysqli_query(

        $conn,

        "INSERT INTO votes(

        voter_id,
        candidate_id,
        election_id

        )

        VALUES(

        '$user_id',
        '$candidate_id',
        '$election_id'

        )"

        );


        /* UPDATE USER */

        mysqli_query(

        $conn,

        "UPDATE users

        SET has_voted=1

        WHERE user_id='$user_id'"

        );


        /* AUDIT LOG */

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
        'Vote Casted'

        )"

        );


        mysqli_commit($conn);

        header("Location: vote.php");
        exit();

    }catch(Exception $e){

        mysqli_rollback($conn);

        echo "

        <div class='alert alert-danger text-center mt-3'>

        Vote Failed

        </div>

        ";

    }

}

?>

<?php include("includes/header.php"); ?>

<div class="container mt-5">

<div class="text-center mb-5">

<h1 class="fw-bold text-primary">

🗳️ Cast Your Vote

</h1>

<h4 class="text-muted">

Active Election:

<span class="text-success">

<?php echo $active_election['title']; ?>

</span>

</h4>

</div>


<?php
if($already_voted)
{
?>

<div class="alert alert-warning text-center shadow p-4">

<h3>

✅ You have already voted.

</h3>

<p>

Thank you for participating in the election.

</p>

<a href="dashboard.php"
class="btn btn-primary">

Back To Dashboard

</a>

</div>

<?php
}
?>


<?php
if(!$already_voted)
{
?>

<form method="POST">

<div class="row g-4">

<?php

while($row=mysqli_fetch_assoc($candidates))
{
?>

<div class="col-md-4">

<div class="card shadow-lg border-0 h-100">

<img 
src="uploads/<?php echo $row['photo']; ?>" class="card-img-top"
style="height:300px; object-fit:cover;">

<div class="card-body text-center">

<div class="form-check">

<input
class="form-check-input"
type="radio"
name="candidate_id"
value="<?php echo $row['candidate_id']; ?>"
required>

</div>

<h3 class="mt-3">

<?php echo $row['candidate_name']; ?>

</h3>

<p class="text-muted">

<?php echo $row['party_name']; ?>

</p>

</div>

</div>

</div>

<?php
}
?>

</div>

<div class="text-center mt-5">

<button
type="submit"
name="vote"
class="btn btn-primary btn-lg px-5">

Submit Vote

</button>

</div>

</form>

<?php
}
?>

</div>


<style>

body{

background:
linear-gradient(
135deg,
#eef2ff,
#ffffff
);

min-height:100vh;

}

.card{

border-radius:20px;

transition:0.3s;

overflow:hidden;

}

.card:hover{

transform:translateY(-10px);

}

.card-img-top{

border-bottom:
3px solid #0d6efd;

}

.form-check-input{

transform:scale(1.5);

cursor:pointer;

}

</style>

<?php include("includes/footer.php"); ?>