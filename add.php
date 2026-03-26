<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Enter data</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>
<body>
	<form  method="POST" class="mt-5 mx-5 container-fluied gap-3" action="insert.php">
		<h2>Insert Patient Data</h2>
		<p class="hint-text">Fill below form:</p>
 			<div class="form-group my-2">
				<div class="row">
					<div class="col">
						<input type="text" class="form-control" name="p_name" placeholder="Enter patient Name" 
						required="true">
					</div>
				</div>        	
			</div>
			<div class="form-group my-2">
				<input type="Number" class="form-control" name="p_age" placeholder="Enter patient Age" 
				required="true" maxlength="5">
        	</div>
			<div class="form-group my-2">
				<input type="text" class="form-control" name="p_ph_no" placeholder="Enter your Mobile Number" required="true" maxlength="10" minlength="10" pattern="[0-9]{10}">
        	</div>

			<div class="form-group my-2">
				<input type="email" class="form-control" name="email" placeholder="Enter your Email id" required="true">
			</div>

			<div class="form-group my-2 row">
				<label>Gender: </label>
				<div class="option col-12">
			        <input type="radio" id="gender" name="gender" value="male" required="true">
			        <label for="rouge">male</label>
			    </div>
			    <div class="option col-12">
			        <input type="radio" id="gender" name="gender" value="female" required="true">
			        <label for="vert">female</label>
			    </div>
			</div>  
			<div class="form-group my-2 row">
				<label>problem : </label>
				<div class="option col-2">
			        <input type="checkbox" id="problem" name="problem[]" value="Cold" >
			        <label for="rouge">Cold</label>
			    </div>
			    <div class="option col-2">
			        <input type="checkbox" id="gender" name="problem[]" value="Headache">
			        <label for="vert">Headache</label>
			    </div>
			    <div class="option col-2">
			        <input type="checkbox" id="problem" name="problem[]" value="Fever" >
			        <label for="rouge">Fever</label>
			    </div>
			    <div class="option col-2">
			        <input type="checkbox" id="gender" name="problem[]" value="other">
			        <label for="vert">Other</label>
			    </div>
				
			</div>      
			<div class="form-group">
				<button type="submit" class="btn btn-success btn-lg btn-block" name="submit">Submit</button>
			</div>
	</form>


</body>
</html>