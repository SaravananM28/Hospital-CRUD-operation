<?php 
//Databse Connection file
include('db_connection.php');
if(isset($_POST['submit']))
  {
  	//getting the post values
    $p_name=$_POST['p_name'];
    $p_age=$_POST['p_age'];
    $contno=$_POST['p_ph_no'];
    $email=$_POST['email'];
    $gender=$_POST['gender'];
    $problem =isset( $_POST['problem'])?implode(",",(array)$_POST['problem']):"";
   
  // Query for data insertion
     $query=mysqli_query($con, "insert into tbl_patients(p_name,p_age, p_ph_no, email, gender, problem) value
      ('$p_name','$p_age', '$contno', '$email', '$gender','$problem')");
    if ($query) {
    echo "<script>alert('You have successfully inserted the data');</script>";
    echo "<script type='text/javascript'> document.location ='index.php'; </script>";
  }
  else
    {
      echo "<script>alert('Something Went Wrong. Please try again');</script>";
    }
}
?>