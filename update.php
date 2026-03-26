<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Update page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>
<body>

<form  method="POST" class="form-control px-5" action="edit.php">
 <?php
    include('db_connection.php');
		$eid=$_GET['id']?? '';
        $ret = mysqli_query($con,"SELECT * FROM tbl_patients WHERE id='$eid'");
		$row=mysqli_fetch_array($ret); 
 ?>
<h2>Update </h2>
<p class="hint-text">Update your info.</p>
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
<div class="form-group">
	<div class="row">
		<div class="col">
			<input type="text" class="form-control" name="p_name" value="<?php  echo $row['p_name'];?>" required="true">
		</div>
	</div>        	
</div>

<div class="form-group">
	<div class="row">
		<div class="col">
			<input type="text" class="form-control" name="p_age" value="<?php  echo $row['p_age'];?>" required="true">
		</div>
	</div>
</div>
<div class="form-group">
     <div>
        <input type="tel" class="form-control" name="p_ph_no" maxlength="10" minlength="10"
         pattern="[0-9]{10}" value="<?php echo $row['p_ph_no']; ?>">
    </div>
</div>

<div class="form-group">
	<input type="email" class="form-control" name="email" value="<?php  echo $row['email'];?>" required="true">
</div>
		
<div class="form-group row">
    <label>Gender : </label>
	<div class="option col-1">
        <input type="radio" id="genderm" name="gender" value="male" <?php if($row['gender'] == 'male') {echo 'checked';} ?>>
        <label for="rouge">male</label>
    </div>
    <div class="option col-1">
    <input type="radio" id="genderf" name="gender" value="female" <?php if($row['gender'] == 'female') {echo 'checked';} ?>>
        <label for="vert">female</label>
    </div> 
</div>
<?php 
$selectedpbm = [];
if(!empty($row['problem'])){
  $selectedpbm = explode(',', $row['problem']);
}
?>
<div class="form-group my-2 row">
        <label>problem : </label>
        <div class="option col-2">
              <input type="checkbox"  name="problem[]" value="Cold" <?php if(in_array("Cold", $selectedpbm))echo 'checked'; ?>>
              <label>Cold</label>
          </div>
          <div class="option col-2">
              <input type="checkbox"  name="problem[]" value="Headache" <?php if(in_array("Headache",$selectedpbm))echo 'checked'; ?>>
              <label>Headache</label>
          </div>
          <div class="option col-2">
              <input type="checkbox"  name="problem[]" value="Fever" <?php if(in_array("Fever",$selectedpbm))echo 'checked'; ?> >
              <label>Fever</label>
          </div>
          <div class="option col-2">
              <input type="checkbox"  name="problem[]" value="other" <?php if(in_array("other",$selectedpbm))echo 'checked'; ?>>
              <label>Other</label>
          </div>
        
      </div>           

<div class="form-group">
	<button type="submit" class="btn btn-success btn-lg btn-block" name="submit">Update</button>
  <a class="btn btn-primary mx-5 p-2" href="index.php ">Back</a>
</div>
</form>
</body>
</html>