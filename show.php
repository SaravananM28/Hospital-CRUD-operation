<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>History</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>
<body>
<table class="table bg-gray mx-5" >         
<tbody>
<?php
include('db_connection.php');
$vid=$_GET['viewid'];
$ret=mysqli_query($con,"select * from tbl_patients where id =$vid");
$cnt=1;
while ($row=mysqli_fetch_array($ret)) {

?>
<tr>
  <th> <h2 class="primary">Patient Details</h2></th>
</tr>
<br>
 <tr>
    <th>Patient Name</th>
    <td><?php  echo $row['p_name'];?></td>
 </tr>
 <tr>
    <th>Patient Age</th>
    <td><?php  echo $row['p_age'];?></td>
  </tr>
  <tr>
    <th>Mobile Number</th>
    <td><?php  echo $row['p_ph_no'];?></td>
  </tr>
  <tr>
  	<th>Email</th>
    <td><?php  echo $row['email'];?></td>
  </tr>
  <tr>
  	<th>gender</th>
    <td><?php  echo $row['gender'];?></td>
  </tr>
  <tr>
    <th>Problem</th>
    <td><?php  echo $row['problem'];?></td>
  </tr>

<?php 
$cnt=$cnt+1;
}?>
                 
</tbody>
</table>
<a class="btn btn-primary mx-5" href="index.php">Back</a>
</body>
</html>