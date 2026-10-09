<?php

include("../db/connection.php");

if(isset($_POST['create']))
{
    $title = $_POST['title'];

    $query = "INSERT INTO elections(
    title,
    start_date,
    end_date,
    status
    )

    VALUES(
    '$title',
    NOW(),
    NOW(),
    'active'
    )";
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
'Created Election'
)"
);
    if(mysqli_query($conn,$query))
    {
        echo "Election Created";
    }
    else
    {
        echo "Error";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">
    <title>Create Election</title>
</head>
<body>

<h2>Create Election</h2>

<form method="POST">

<input type="text"
       name="title"
       placeholder="Election Title"
       required>

<br><br>

<button type="submit"
        name="create">

Create Election

</button>

</form>
<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>
</body>
</html>