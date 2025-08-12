<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['avmsaid']==0)) {
  header('location:logout.php');
  } else{
 

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Required meta tags-->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="au theme template">
    <meta name="author" content="Hau Nguyen">
    <meta name="keywords" content="au theme template">

    <!-- Title Page-->
    <title>VAMS | User Info</title>

    <!-- Fontfaces CSS-->
    <link href="css/font-face.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <link href="vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">

    <!-- Bootstrap CSS-->
    <link href="vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet" media="all">

    <!-- Vendor CSS-->
    <link href="vendor/animsition/animsition.min.css" rel="stylesheet" media="all">
    <link href="vendor/bootstrap-progressbar/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet" media="all">
    <link href="vendor/wow/animate.css" rel="stylesheet" media="all">
    <link href="vendor/css-hamburgers/hamburgers.min.css" rel="stylesheet" media="all">
    <link href="vendor/slick/slick.css" rel="stylesheet" media="all">
    <link href="vendor/select2/select2.min.css" rel="stylesheet" media="all">
    <link href="vendor/perfect-scrollbar/perfect-scrollbar.css" rel="stylesheet" media="all">

    <!-- Main CSS-->
    <link href="css/theme.css" rel="stylesheet" media="all">

</head>

<body class="animsition">
    <div class="page-wrapper">
        <!-- HEADER MOBILE-->
        <?php include_once('includes/sidebar.php');?>
   
        <div class="page-container">
            <!-- HEADER DESKTOP-->
            <?php include_once('includes/header.php');?>
            <!-- HEADER DESKTOP-->

            <!-- MAIN CONTENT-->
            <div class="main-content">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        <div class="row">
                          <?php
                            $user_id = $_GET['user_id'];
                            $check_info = mysqli_query($con, "SELECT * FROM tbladmin WHERE ID = '{$user_id}'");
                            $info = mysqli_fetch_assoc($check_info);
                          ?>
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-header">
                                        <strong>Create</strong> Edit User
                                    </div>
                                    <div class="card-body card-block">
                                        <form action="edit-user.php" method="post" enctype="multipart/form-data" class="form-horizontal">
                                            <p style="font-size:16px; color:red" align="center"> 
                                                <?php if($msg){
                                                    echo $msg;
                                                }  ?> 
                                            </p>
                                            <input type="hidden" id="user_id" name="user_id" value="<?= $user_id ?>" class="form-control" required="true">
                                            <div class="row form-group">
                                                <div class="col col-md-2">
                                                    <label for="text-input" class=" form-control-label">Fullname</label>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <input type="text" id="fullname" name="fullname" placeholder="Full Name" value="<?= $info['AdminName']?>" class="form-control" required="true">
                                                </div>

                                                <div class="col col-md-2">
                                                <label for="text-input" class=" form-control-label">UserName</label>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                  <input type="text" id="username" name="username" placeholder="username Name" value="<?= $info['UserName']?>" class="form-control" required="true">
                                                </div>
                                                </div>
                                            
                                            <div class="row form-group">
                                                <div class="col col-md-2">
                                                    <label for="password-input" class=" form-control-label">Phone Number</label>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <input type="text" id="phone" name="phone" placeholder="Mobile Number" value="<?= $info['MobileNumber']?>" class="form-control" required="true">
                                                    
                                                </div>
                                          
                                                <div class="col col-md-2">
                                                    <label for="password-input" class=" form-control-label">Email</label>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <input type="email" id="email" name="email" placeholder="Email" value="<?= $info['Email']?>" class="form-control" required="true">
                                                    
                                                </div>
                                            </div>


                                            
                                            <div class="row form-group">
                                                <div class="col col-md-2">
                                                    <label for="password-input" class=" form-control-label">Role </label>
                                                </div>
                                                <div class="col-12 col-md-10">
                                                <select name="role_as" class="form-control" required="true">
                                                    <option value="Admin" <?= isset($info['role_as']) && $info['role_as'] == 'Admin' ? 'Selected':'' ?>>Admin</option>
                                                    <option value="Visitor_reg" <?= isset($info['role_as']) && $info['role_as'] == 'Visitor_reg' ? 'Selected':'' ?>>Visitor Registrer</option>
                                                </select>
                                                </div>
                                            </div>
                                            
                                          <div class="card-footer">
                                        <p style="text-align: center;"><button type="submit" name="submit" id="submit" class="btn btn-primary btn-sm">Create
                                        </button></p>
                                        
                                    </div>
                                        </form>
                                    </div>
                                   
                                </div>
                       
                        </div>
                        
                    </div>
               
 
<?php include_once('includes/footer.php');?>
   </div> </div>
            </div>
        </div>
</div>
    <!-- Jquery JS-->
    <script src="vendor/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap JS-->
    <script src="vendor/bootstrap-4.1/popper.min.js"></script>
    <script src="vendor/bootstrap-4.1/bootstrap.min.js"></script>
    <!-- Vendor JS       -->
    <script src="vendor/slick/slick.min.js">
    </script>
    <script src="vendor/wow/wow.min.js"></script>
    <script src="vendor/animsition/animsition.min.js"></script>
    <script src="vendor/bootstrap-progressbar/bootstrap-progressbar.min.js">
    </script>
    <script src="vendor/counter-up/jquery.waypoints.min.js"></script>
    <script src="vendor/counter-up/jquery.counterup.min.js">
    </script>
    <script src="vendor/circle-progress/circle-progress.min.js"></script>
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="vendor/chartjs/Chart.bundle.min.js"></script>
    <script src="vendor/select2/select2.min.js">
    </script>
<script type="text/javascript">

</script
    <!-- Main JS-->
    <script src="js/main.js"></script>

</body>

</html>
<!-- end document-->
<?php }  ?>