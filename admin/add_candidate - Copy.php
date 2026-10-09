<?php

include("../db/connection.php");

if(isset($_POST['add']))
{
    $election_id =
    $_POST['election_id'];

    $candidate_name =
    $_POST['candidate_name'];

    $party_name =
    $_POST['party_name'];



    /*
    -----------------------------
    IMAGE UPLOAD
    -----------------------------
    */

   $photo_name =time() .
   $_FILES['photo']['name'];

    $temp_name =
    $_FILES['photo']['tmp_name'];

    $folder =
    "../uploads/" . $photo_name;

    move_uploaded_file(
    $temp_name,
    $folder
    );



    /*
    -----------------------------
    INSERT CANDIDATE
    -----------------------------
    */

    $query =

    "INSERT INTO candidates(

    election_id,
    candidate_name,
    party_name,
    photo

    )

    VALUES(

    '$election_id',
    '$candidate_name',
    '$party_name',
    '$photo_name'

    )";



    if(mysqli_query($conn,$query))
    {

        /*
        AUDIT LOG
        */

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
        'Added Candidate'

        )"
        );

        echo "Candidate Added Successfully";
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
<title>Add Candidate</title>

<style>

body{
    font-family:Arial;
    background:#f4f4f4;
    padding:30px;
}

.container{
    width:400px;
    margin:auto;
    background:white;
    padding:20px;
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

<h2>Add Candidate</h2>

<form method="POST"
enctype="multipart/form-data">

<input type="number"

name="election_id"

placeholder="Election ID"

required>



<input type="text"

name="candidate_name"

placeholder="Candidate Name"

required>



<input type="text"

name="party_name"

placeholder="Party Name"

required>



<input type="file"

name="photo"

required>



<button type="submit"
name="add">

Add Candidate

</button>

</form>

</div>
<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>
</body>
</html>