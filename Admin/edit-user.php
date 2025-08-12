<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if(isset($_POST['submit']))
  {
    $fullname = $_POST['fullname'];
    $email    = $_POST['email'];
    $username = $_POST['username'];
    $phone    = $_POST['phone'];
    $role     = $_POST['role_as'];
    $user_id = $_POST['user_id'];
    
            $query=mysqli_query($con,"UPDATE tbladmin SET AdminName = '$fullname', UserName = '$username', MobileNumber = '$phone', Email = '$email', role_as = '$role' WHERE ID = '$user_id'");

            if ($query) {
                echo "<script>alert('User Details successfully Updated');</script>"; 
                echo "<script>window.location.href = 'users-lists.php'</script>";    
            }else{
                echo "<script>alert('Something Went wrong. Please Try agaian');</script>"; 
                echo "<script>window.location.href = 'users-lists.php'</script>";    
            } 
    }
    

?>