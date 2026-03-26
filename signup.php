<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Sign Up</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>
<body class="bg-info">
	<form  method="POST" class="card w-25  mt-5 mx-5 container-fluied gap-3" action="signup.php" style="justify-self: center;padding: 12px;border-radius: 10px;">
		<h2 class=" text-primary">👤Sign Up</h2>
		<p class="hint-text">Hi User</p>
 			<div class="form-group my-2">
				<div class="row">
					<div class="col">
						<label>Name:</label>
						<input type="text" class="form-control" name="name" placeholder="Enter Your Name" 
						required="true">
					</div>
				</div>        	
			</div>
			<div class="form-group my-2">
				<label>Email:</label>
				<input type="email" class="form-control" name="email" placeholder="Enter Your Email Address" 
				required="true">
        	</div>
			<div class="form-group my-2">
				<label>Password:</label>
				<input type="Password" class="form-control" name="psw" placeholder="Enter Your Password" required="true" >
        	</div>
        	<div class="form-group my-2" style="display: flex;justify-content: space-evenly;">
        		<input type="submit" name="submit" class="btn btn-primary">
        		<a href="" class="btn ">Back</a>
        	</div>
	</form>

<?php 
//Databse Connection file
include('db_connection.php');
if(isset($_POST['submit']))
  {
  	//getting the post values
    $u_name=$_POST['name'];
    $u_email=$_POST['email'];
    $u_psw=$_POST['psw'];
   
  // Query for data insertion
     $query=mysqli_query($con, "insert into tbl_users(name,email, psw) value
      ('$u_name','$u_email', '$u_psw')");
    if ($query) {
    echo "<script>alert('You have successfully inserted the data');</script>";
    echo "<script type='text/javascript'> document.location ='signup.php'; </script>";
  }
  else
    {
      echo "<script>alert('Something Went Wrong. Please try again');</script>";
    }
}
?>
</body>
</html>