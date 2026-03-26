<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Hospital Page</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>
<body>

	<h2 class="text-primary mb-3">Patient Data Management</h2>
	<table class="table container" >
		<thead>
			<tr>
				<th>ID</th>
				<th>Patient Name</th>
				<th>Patient Age</th>
				<th>Phone no</th>
				<th>Email</th>
				<th>Gender</th>
				<th>Problem</th>
				<th>Action</th>
			</tr>
		</thead>
		<tbody>
			<?php
			include('db_connection.php');
			$ret=mysqli_query($con,"select * From tbl_patients");
			$row=mysqli_num_rows($ret);
			if($row>0){
				while ($row=mysqli_fetch_array($ret)) {
			?>
			<tr>
				<td><?php echo $row['id'] ?></td>
				<td><?php echo $row['p_name'] ?></td>
				<td><?php echo $row['p_age'] ?></td>
				<td><?php echo $row['p_ph_no'] ?></td>
				<td><?php echo $row['email'] ?></td>
				<td><?php echo $row['gender'] ?></td>
				<td><?php echo $row['problem'] ?></td>
				<td>
<a href="show.php?viewid=<?php echo htmlentities ($row['id']);?>" class="view" title="View"data-toggle="tooltip">
	<i class="material-icons">👁️</i>
</a>
<a href="update.php?id=<?php echo htmlentities ($row['id']);?>" class="edit" title="Edit" data-toggle="tooltip"> <i>🖊️</i>
</a>                       
<a href="delete.php?id=<?php echo ($row['id']);?>" class="delete" title="Delete" data-toggle="tooltip" onclick="return confirm('Do you really want to Delete ?');"><i>❌</i></a>
</td>
			</tr>
			<?php 
				}
			} else {
				?>
			<tr>
			<th style="text-align:center; color:red;" colspan="6">No Record Found</th>
			echo "<script type='text/javascript'> document.location ='add.php'; </script>";
			</tr>
			<?php 
		} 
		?> 
		</tbody>
	</table>
	<a href="add.php" class="btn btn-primary mx-5"> +Add User</a>
</body>
</html>