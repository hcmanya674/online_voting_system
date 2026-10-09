<?php

include("db/connection.php");

$query = "

SELECT
candidates.candidate_name,
candidates.party_name,
COUNT(votes.vote_id) AS total_votes

FROM candidates

LEFT JOIN votes
ON candidates.candidate_id = votes.candidate_id

GROUP BY candidates.candidate_id

ORDER BY total_votes DESC

";

$result = mysqli_query($conn,$query);

$total_query = mysqli_query(
$conn,
"SELECT COUNT(*) AS total
 FROM votes"
);

$total_votes_data = mysqli_fetch_assoc($total_query);

$total_votes = $total_votes_data['total'];

?>
<?php include("includes/header.php"); ?>

<div class="container mt-5">

<div class="card shadow p-4">

<h2 class="text-center mb-4">

Election Results

</h2>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>Candidate</th>
<th>Party</th>
<th>Total Votes</th>

</tr>

</thead>

<tbody>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td>

<?php
echo $row['candidate_name'];
?>

</td>

<td>

<?php
echo $row['party_name'];
?>

</td>

<td>

<?php
echo $row['total_votes'];
?>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<?php include("includes/footer.php"); ?>