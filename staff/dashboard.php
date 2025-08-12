<?php
session_start();
error_reporting();
include('includes/dbconnection.php'); // Adjust path to dbconnection.php

// Check if user is logged in
if (strlen($_SESSION['avmsaid'] == 0)) {
    header('location:logout.php');
    exit();
}

// Check if the logged-in user's role is allowed to view this specific staff dashboard
// This prevents 'Admin' or 'Visitor_reg' from accessing this page directly if not intended
$allowed_roles = ['HoD', 'Dean', 'Accountant', 'Registrar'];
if (!in_array($_SESSION['role_as'], $allowed_roles)) {
    echo "<script>alert('You do not have permission to access this page.');</script>";
    echo "<script>window.location.href='dashboard.php';</script>"; // Redirect to their default dashboard
    exit();
}

// Get the logged-in staff's department ID
$loggedInDepartmentID = $_SESSION['departmentid'];
$loggedInDepartmentName = '';

// Fetch the department name using the department ID
if ($loggedInDepartmentID) {
    $stmt_dept = mysqli_prepare($con, "SELECT departmentName FROM tbldepartment WHERE id = ?");
    mysqli_stmt_bind_param($stmt_dept, "i", $loggedInDepartmentID);
    mysqli_stmt_execute($stmt_dept);
    $result_dept = mysqli_stmt_get_result($stmt_dept);
    $row_dept = mysqli_fetch_assoc($result_dept);
    if ($row_dept) {
        $loggedInDepartmentName = $row_dept['departmentName'];
    }
    mysqli_stmt_close($stmt_dept);
}

// Prepare the department name for SQL query
$deptNameToFilter = mysqli_real_escape_string($con, $loggedInDepartmentName);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="VAMS Staff Dashboard">
    <meta name="author" content="Your Name/Organisation">
    <meta name="keywords" content="VAMS, Staff, Dashboard, Department">

    <title>VAMS :: <?php echo htmlspecialchars($loggedInDepartmentName ?: 'My Department'); ?> Dashboard</title>

    <link href="css/font-face.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet" media="all">
    <link href="vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">

    <link href="vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet" media="all">

    <link href="vendor/animsition/animsition.min.css" rel="stylesheet" media="all">
    <link href="vendor/bootstrap-progressbar/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet" media="all">
    <link href="vendor/wow/animate.css" rel="stylesheet" media="all">
    <link href="vendor/css-hamburgers/hamburgers.min.css" rel="stylesheet" media="all">
    <link href="vendor/slick/slick.css" rel="stylesheet" media="all">
    <link href="vendor/select2/select2.min.css" rel="stylesheet" media="all">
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
                            <div class="col-md-12">
                                <div class="overview-wrap">
                                    <h2 class="title-1">Dashboard for <?php echo htmlspecialchars($loggedInDepartmentName ?: 'Your Department'); ?></h2>
                                </div>
                                <?php if (!$loggedInDepartmentName && $loggedInDepartmentID) { ?>
                                    <div class="alert alert-warning mt-3">
                                        Could not find department name for your assigned Department ID (<?php echo htmlspecialchars($loggedInDepartmentID); ?>). Please contact administrator.
                                    </div>
                                <?php } elseif (!$loggedInDepartmentID) { ?>
                                    <div class="alert alert-warning mt-3">
                                        Your account is not assigned to a specific department. Please contact administrator.
                                    </div>
                                <?php } ?>
                            </div>
                        </div>

                        <div class="row m-t-25">
                            <?php
                            // Todays visitors for this department
                            $query_today = mysqli_query($con, "SELECT ID FROM tblvisitor WHERE DATE(EnterDate)=CURDATE() AND department_name = '$deptNameToFilter';");
                            $count_today_visitors = mysqli_num_rows($query_today);
                            ?>
                            <div class="col-sm-6 col-lg-3">
                                <div class="overview-item overview-item--c1">
                                    <div class="overview__inner">
                                        <div class="overview-box clearfix">
                                            <div class="icon">
                                                <i class="zmdi zmdi-account-o"></i>
                                            </div>
                                            <div class="text">
                                                <h2><?php echo $count_today_visitors; ?></h2>
                                                <span>Todays Visitors</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php
                            // Yesterdays visitors for this department
                            $query_yesterday = mysqli_query($con, "SELECT ID FROM tblvisitor WHERE DATE(EnterDate)=CURDATE()-1 AND department_name = '$deptNameToFilter';");
                            $count_yesterday_visitors = mysqli_num_rows($query_yesterday);
                            ?>
                            <div class="col-sm-6 col-lg-3">
                                <div class="overview-item overview-item--c2">
                                    <div class="overview__inner">
                                        <div class="overview-box clearfix">
                                            <div class="icon">
                                                <i class="zmdi zmdi-account-o"></i>
                                            </div>
                                            <div class="text">
                                                <h2><?php echo $count_yesterday_visitors; ?></h2>
                                                <span>Yesterday Visitors</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php
                            // Last Sevendays visitors for this department
                            $query_7days = mysqli_query($con, "SELECT ID FROM tblvisitor WHERE DATE(EnterDate)>=(DATE(NOW()) - INTERVAL 7 DAY) AND department_name = '$deptNameToFilter';");
                            $count_lastsevendays_visitors = mysqli_num_rows($query_7days);
                            ?>
                            <div class="col-sm-6 col-lg-3">
                                <div class="overview-item overview-item--c3">
                                    <div class="overview__inner">
                                        <div class="overview-box clearfix">
                                            <div class="icon">
                                                <i class="zmdi zmdi-account-o"></i>
                                            </div>
                                            <div class="text">
                                                <h2><?php echo $count_lastsevendays_visitors; ?></h2>
                                                <span>Last 7 Days Visitors</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php
                            // Total Visitors till Date for this department
                            $query_total = mysqli_query($con, "SELECT ID FROM tblvisitor WHERE department_name = '$deptNameToFilter';");
                            $count_total_visitors = mysqli_num_rows($query_total);
                            ?>
                            <div class="col-sm-6 col-lg-3">
                                <div class="overview-item overview-item--c4">
                                    <div class="overview__inner">
                                        <div class="overview-box clearfix">
                                            <div class="icon">
                                                <i class="zmdi zmdi-account-o"></i>
                                            </div>
                                            <div class="text">
                                                <h2><?php echo $count_total_visitors; ?></h2>
                                                <span>Total Visitors Till Date</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <?php
                            // Total Passes created for this department
                            // Assuming tblvisitorpass also has 'department_name'
                            $query_passes = mysqli_query($con, "SELECT ID FROM tblvisitorpass WHERE department_name = '$deptNameToFilter';");
                            $totalpass = mysqli_num_rows($query_passes);
                            ?>
                            <div class="col-sm-6 col-lg-3">
                                <div class="overview-item overview-item--c3">
                                    <div class="overview__inner">
                                        <div class="overview-box clearfix">
                                            <div class="icon">
                                                <i class="zmdi zmdi-file-text"></i>
                                            </div>
                                            <div class="text">
                                                <h2><?php echo $totalpass; ?></h2>
                                                <span>Total Pass Created for Dept.</span>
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

</body>

</html>