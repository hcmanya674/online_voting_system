<?php

session_start();

include("db/connection.php");

$user_id = $_SESSION['user_id'];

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
'User Logged Out'
)"
);

session_destroy();

header("Location: login.php");

?>