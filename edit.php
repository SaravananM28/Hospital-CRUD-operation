<?php 
include('db_connection.php');
if(isset($_POST['submit']))
  {
    $eid=$_POST['id'];
    //Getting Post Values
    $name=$_POST['p_name'];
    $age=$_POST['p_age'];
    $contno=$_POST['p_ph_no'];
    $email=$_POST['email'];
    $gender=$_POST['gender'];
    $problem =isset( $_POST['problem'])?implode(",", (array)$_POST['problem']):"";

    //Query for data updation
     $query=mysqli_query($con, "update  tbl_patients set p_name='$name',p_age='$age', p_ph_no='$contno', email='$email', gender='$gender', problem='$problem' where id='$eid'");
     
    if ($query) {
    echo "<script>alert('You have successfully update the data');</script>";
    echo "<script type='text/javascript'> document.location ='index.php'; </script>";
  }
  else
    {
      echo "<script>alert('Something Went Wrong. Please try again');</script>";
    }
}
?>