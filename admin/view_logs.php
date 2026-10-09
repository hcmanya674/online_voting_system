<?php

include("../db/connection.php");

$query = "
SELECT *
FROM audit_logs
ORDER BY action_time DESC
";

$result = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html>
<head>

<title>Audit Logs</title>
<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">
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

</style>

</head>
<body>

<h2>System Audit Logs</h2>

<table>

<tr>

<th>Log ID</th>
<th>User Type</th>
<th>User ID</th>
<th>Action</th>
<th>Time</th>

</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td>
<?php echo $row['log_id']; ?>
</td>

<td>
<?php echo $row['user_type']; ?>
</td>

<td>
<?php echo $row['user_id']; ?>
</td>

<td>
<?php echo $row['action_performed']; ?>
</td>

<td>
<?php echo $row['action_time']; ?>
</td>

</tr>

<?php } ?>

</table>
<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>
</body>
</html>