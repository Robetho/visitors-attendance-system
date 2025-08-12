<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (strlen($_SESSION['avmsaid'] == 0)) {
    header('location:logout.php');
} else {
    // Fetch departments from the database
    // $departments = [];
    // $department_query = mysqli_query($con, "SELECT ID, DepartmentName FROM tbldepartment ORDER BY DepartmentName ASC");
    // if ($department_query) {
    //     while ($row = mysqli_fetch_array($department_query)) {
    //         $departments[] = $row;
    //     }
    // } else {
    //     // Handle database query error if needed
    //     error_log("Error fetching departments: " . mysqli_error($con));
    // }

    if (isset($_POST['submit'])) {
        $fullname = $_POST['fullname'];
        $email = $_POST['email'];
        $username = $_POST['username'];
        $password = $_POST['password'];
        $c_password = $_POST['comfirm_password'];
        $phone = $_POST['phone'];
        $role = $_POST['role_as'];
        $department_id = $_POST['department'];

        

        if ($c_password != $password) {
            $msg = "Confirm password does not match the password.";
        } else {
            $check_info = mysqli_query($con, "SELECT * FROM tbladmin WHERE UserName = '{$username}' OR Email = '{$email}' ");
            if (mysqli_num_rows($check_info) > 0) {
                $msg = "Sorry! Username or email is already registered. Please try another.";
            } else {
                $pass = md5($password);

                // Update the INSERT query to include the department_id column
                // *** IMPORTANT: Replace 'DepartmentIDColumnName' with the actual column name in your tbladmin table that stores the department ID. ***
                // Ensure your tbladmin table has a column (e.g., DepartmentID) to store the foreign key from tbldepartment.
                $query = mysqli_query($con, "INSERT INTO tbladmin (AdminName, UserName, MobileNumber, Email, Password, role_as, DepartmentID)
                                VALUES('$fullname','$username','$phone','$email','$pass','$role', '$department_id')");

                if ($query) {
                    echo "<script>alert('User Account Created successfully');</script>";
                    echo "<script>window.location.href = 'users-lists.php'</script>";
                } else {
                    echo "<script>alert('Something Went wrong. Please Try again');</script>";
                    echo "<script>window.location.href = 'add-new-user.php'</script>";
                }
            }
        }
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="au theme template">
    <meta name="author" content="Hau Nguyen">
    <meta name="keywords" content="au theme template">

    <title>VAMS | Create User</title>

    <link href="css/font-face.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <link href="vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">

    <link href="vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet" media="all">

    <link href="vendor/animsition/animsition.min.css" rel="stylesheet" media="all">
    <link href="vendor/bootstrap-progressbar/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet" media="all">
    <link href="vendor/wow/animate.css" rel="stylesheet" media="all">
    <link href="vendor/css-hamburgers/hamburgers.min.css" rel="stylesheet" media="all">
    <link href="vendor/slick/slick.css" rel="stylesheet" media="all">
    <link href="vendor/select2/select2.min.css" rel="stylesheet" media="all">
    <link href="vendor/perfect-scrollbar/perfect-scrollbar.css" rel="stylesheet" media="all">

    <link href="css/theme.css" rel="stylesheet" media="all">

</head>

<body class="animsition">
    <div class="page-wrapper">
        <?php include_once('includes/sidebar.php');?>
    
        <div class="page-container">
            <?php include_once('includes/header.php');?>
            <div class="main-content">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-header">
                                        <strong>Create</strong> New User
                                    </div>
                                    <div class="card-body card-block">
                                        <form action="" method="post" enctype="multipart/form-data" class="form-horizontal">
                                            <p style="font-size:16px; color:red" align="center">
                                                <?php if($msg){
                                                    echo $msg;
                                                }  ?>
                                            </p>
                                            <div class="row form-group">
                                                <div class="col col-md-2">
                                                    <label for="fullname" class="form-control-label">Fullname</label>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <input type="text" id="fullname" name="fullname" placeholder="Full Name" class="form-control" required="true">
                                                </div>

                                                <div class="col col-md-2">
                                                    <label for="username" class="form-control-label">UserName</label>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <input type="text" id="username" name="username" placeholder="Username" class="form-control" required="true">
                                                </div>
                                            </div>

                                            <div class="row form-group">
                                                <div class="col col-md-2">
                                                    <label for="password" class="form-control-label">Password</label>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <input type="password" id="password" name="password" placeholder="Enter Password" class="form-control" required="true">
                                                </div>

                                                <div class="col col-md-2">
                                                    <label for="comfirm_password" class="form-control-label">Confirm Password</label>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <input type="password" id="comfirm_password" name="comfirm_password" placeholder="Re-type Password" class="form-control" required="true">
                                                </div>
                                            </div>
                                            
                                            <div class="row form-group">
                                                <div class="col col-md-2">
                                                    <label for="phone" class="form-control-label">Phone Number</label>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <input type="text" id="phone" name="phone" placeholder="Mobile Number" class="form-control" required="true" maxlength="11">
                                                </div>
                                            
                                                <div class="col col-md-2">
                                                    <label for="email" class="form-control-label">Email</label>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <input type="email" id="email" name="email" placeholder="Email" class="form-control" required="true">
                                                </div>
                                            </div>
                                            
                                            <div class="row form-group">
                                                <div class="col col-md-2">
                                                    <label for="role_as" class="form-control-label">Role </label>
                                                </div>
                                                <div class="col-12 col-md-10">
                                                    <select name="role_as" id="role_as" class="form-control" required="true" onchange="">
                                                        <option selected disabled>~~ Select one ~~</option>
                                                        <option value="Admin">Admin</option>
                                                        <option value="Visitor_reg">Visitor Registrar</option>
                                                        <option value="HoD">HoD</option>
                                                        <option value="Dean">Dean</option>
                                                        <option value="Accountant">Accountant</option>
                                                        <option value="Registrar">Registrar</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="row form-group" id="department_field" >
                                                <div class="col col-md-2">
                                                    <label for="department" class="form-control-label">Department</label>
                                                </div>
                                                <div class="col-12 col-md-10">
                                                    <select name="department" id="department" class="form-control">
                                                        <option value="">Select Department</option>
                                                        <?php
                                                        $departments = mysqli_query($con, "SELECT id, DepartmentName FROM tbldepartment ORDER BY DepartmentName ASC");
                                                        foreach ($departments as $dept) {
                                                            echo '<option value="' . $dept['id'] . '">' . htmlspecialchars($dept['DepartmentName']) . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            
                                            <div class="card-footer">
                                                <p style="text-align: center;">
                                                    <button type="submit" name="submit" id="submit" class="btn btn-primary btn-sm">Create</button>
                                                </p>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php include_once('includes/footer.php');?>
            </div>
        </div>
    </div>
    <script src="vendor/jquery-3.2.1.min.js"></script>
    <script src="vendor/bootstrap-4.1/popper.min.js"></script>
    <script src="vendor/bootstrap-4.1/bootstrap.min.js"></script>
    <script src="vendor/slick/slick.min.js"></script>
    <script src="vendor/wow/wow.min.js"></script>
    <script src="vendor/animsition/animsition.min.js"></script>
    <script src="vendor/bootstrap-progressbar/bootstrap-progressbar.min.js"></script>
    <script src="vendor/counter-up/jquery.waypoints.min.js"></script>
    <script src="vendor/counter-up/jquery.counterup.min.js"></script>
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="vendor/chartjs/Chart.bundle.min.js"></script>
    <script src="vendor/select2/select2.min.js"></script>
    <script src="js/main.js"></script>

    <script>
        function toggleDepartmentField() {
            var roleSelect = document.getElementById('role_as');
            var departmentField = document.getElementById('department_field');
            var departmentSelect = document.getElementById('department');

            if (roleSelect.value === 'HoD') {
                departmentField.style.display = 'flex'; // Use 'flex' for row form-group
                departmentSelect.setAttribute('required', 'true');
            } else {
                departmentField.style.display = 'none';
                departmentSelect.removeAttribute('required');
                departmentSelect.value = ''; // Reset selected department when hidden
            }
        }
    </script>

</body>

</html>
<?php } ?>