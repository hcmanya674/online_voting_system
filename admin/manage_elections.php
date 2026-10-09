<?php

include("../db/connection.php");

if(isset($_GET['activate']))
{
    $election_id = $_GET['activate'];

    mysqli_query(
    $conn,

    "UPDATE elections
     SET status='completed'
     WHERE status='active'"
    );

    mysqli_query(
    $conn,

    "UPDATE elections
     SET status='active'
     WHERE election_id='$election_id'"
    );

    mysqli_query(
    $conn,

    "INSERT INTO audit_logs(
    user_type,
    user_id,
    action_performed
    )

    VALUES(
    'admin',
    '1',
    'Activated Election'
    )"
    );

    echo "Election Activated";
}

if(isset($_GET['complete']))
{
    $election_id = $_GET['complete'];

    mysqli_query(
    $conn,

    "UPDATE elections
     SET status='completed'
     WHERE election_id='$election_id'"
    );

    mysqli_query(
    $conn,

    "INSERT INTO audit_logs(
    user_type,
    user_id,
    action_performed
    )

    VALUES(
    'admin',
    '1',
    'Completed Election'
    )"
    );

    echo "Election Completed";
}

$query =
"SELECT * FROM elections";

$result = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html>
<head>
<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">
<title>Manage Elections</title>

<style>

body{
    font-family:Arial;
    padding:30px;
    background:#f4f4f4;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

th,td{
    border:1px solid #ccc;
    padding:12px;
    text-align:center;
}

th{
    background:#007bff;
    color:white;
}

a{
    padding:8px 12px;
    background:#007bff;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

.complete{
    background:red;
}

</style>

</head>
<body>

<h2>Manage Elections</h2>

<table>

<tr>

<th>ID</th>
<th>Election Title</th>
<th>Status</th>
<th>Action</th>

</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td>
<?php echo $row['election_id']; ?>
</td>

<td>
<?php echo $row['title']; ?>
</td>

<td>
<?php echo $row['status']; ?>
</td>

<td>

<a href="?activate=<?php
echo $row['election_id'];
?>">

Activate

</a>

<a class="complete"
href="?complete=<?php
echo $row['election_id'];
?>">

Complete

</a>

</td>

</tr>

<?php } ?>

</table>
<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>
</body>
</html>