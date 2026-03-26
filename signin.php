<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Sign In</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>
<body class="bg-info">
	<form  method="POST" class="card w-25  mt-5 mx-5 container-fluied gap-3" action="insert.php" style="justify-self: center;padding: 12px;border-radius: 10px;">
		<h2 class=" text-primary">Sign In</h2>
		<p class="hint-text">welcome back</p>			
			<div class="form-group my-2">
				<label>Email:</label>
				<input type="email" class="form-control" name="email" placeholder="Enter Your Email Address" 
				required="true">
        	</div>
			<div class="form-group my-2">
				<label>Password:</label>
				<input type="Password" class="form-control" name="p_ph_no" placeholder="Enter your Mobile Number" required="true" maxlength="10" minlength="10" pattern="[0-9]{10}">
        	</div>
        	<div class="form-group my-2" style="display: flex;justify-content: space-evenly;">
        		<input type="submit" name="submit" class="btn btn-primary">
        		<a href="" class="btn ">Back</a>
        	</div>
	</form>
</body>

</html>