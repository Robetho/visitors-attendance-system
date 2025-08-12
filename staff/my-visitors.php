<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php'); // Rekebisha njia ya dbconnection.php

// Hakikisha mtumiaji amelogin na ana role inayostahiki
$allowed_roles = ['HoD', 'Dean', 'Accountant', 'Registrar'];
if (strlen($_SESSION['avmsaid'] == 0) || !in_array($_SESSION['role_as'], $allowed_roles)) {
    header('location:logout.php'); // Rudisha user nje kama hana ruhusa
    exit();
}

// Pata DepartmentID ya mtumiaji aliyelogin
$loggedInDepartmentID = $_SESSION['departmentid'] ?? null;
$loggedInDepartmentName = '';

if ($loggedInDepartmentID) {
    // Pata jina la department kulingana na ID yake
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

// Kama hakuna Department ID au jina la department halijapatikana, toa ujumbe au rudisha
if (!$loggedInDepartmentID || !$loggedInDepartmentName) {
    // Unaweza ku-redirect au kuonyesha ujumbe wa makosa
    echo "<script>alert('Your account is not assigned to a department or department details are missing. Please contact administrator.');</script>";
    echo "<script>window.location.href='dashboard.php';</script>"; // Au rudi kwenye dashboard yao
    exit();
}

// Punguza jina la department kwa ajili ya kutumika kwenye SQL query
$deptNameToFilter = mysqli_real_escape_string($con, $loggedInDepartmentName);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="VAMS My Visitors">
    <meta name="author" content="Your Name">
    <meta name="keywords" content="VAMS Visitors">

    <title>VAMS :: My Department Visitors</title>

    <link href="css/font-face.css" rel="stylesheet" media="all"> <link href="vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all"> <link href="vendor/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet" media="all"> <link href="vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all"> <link href="vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet" media="all"> <link href="vendor/animsition/animsition.min.css" rel="stylesheet" media="all"> <link href="vendor/bootstrap-progressbar/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet" media="all"> <link href="vendor/wow/animate.css" rel="stylesheet" media="all"> <link href="vendor/css-hamburgers/hamburgers.min.css" rel="stylesheet" media="all"> <link href="vendor/slick/slick.css" rel="stylesheet" media="all"> <link href="vendor/select2/select2.min.css" rel="stylesheet" media="all"> <link href="vendor/perfect-scrollbar/perfect-scrollbar.css" rel="stylesheet" media="all"> <link href="css/theme.css" rel="stylesheet" media="all"> </head>

<body class="animsition">
    <div class="page-wrapper">
        <?php include_once('includes/sidebar.php');?> <div class="page-container">
            <?php include_once('includes/header.php');?> <div class="main-content">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="table-responsive table--no-card m-b-30">
                                    <h3 align="center">Visitors for <?php echo htmlspecialchars($loggedInDepartmentName); ?> Department</h3>
                                    <hr />
                                    <table class="table table-borderless table-striped table-earning">
                                        <thead>
                                            <tr>
                                                <th>S.NO</th>
                                                <th>Visitor Name</th>
                                                <th>Category</th>
                                                <th>Department Name</th>
                                                <th>Whom To Visit</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // HAPA NDIYO MABADILIKO MAKUU KWENYE SQL QUERY
                                            // Chagua wageni ambao field ya 'department_name' inalingana na department ya mtumiaji aliyelogin
                                            $ret = mysqli_query($con, "SELECT * FROM tblvisitor WHERE department_name = '$deptNameToFilter' ORDER BY ID DESC");
                                            $cnt = 1;
                                            while ($row = mysqli_fetch_array($ret)) {
                                            ?>
                                                <tr>
                                                    <td><?php echo $cnt;?></td>
                                                    <td><?php echo htmlspecialchars($row['VisitorName']);?></td>
                                                    <td><?php echo htmlspecialchars($row['categoryName']);?></td>
                                                    <td><?php echo htmlspecialchars($row['department_name']);?></td>
                                                    <td><?php echo htmlspecialchars($row['WhomtoMeet']);?></td>
                                                    <td><a href="visitor-details.php?editid=<?php echo $row['ID'];?>" title="View Full Details" class="btn btn-primary">View Details</a></td>
                                                </tr>
                                            <?php
                                                $cnt = $cnt + 1;
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <?php include_once('includes/footer.php');?> </div>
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
    <script src="vendor/circle-progress/circle-progress.min.js"></script> 
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.js"></script> 
    <script src="vendor/chartjs/Chart.bundle.min.js"></script> 
    <script src="vendor/select2/select2.min.js"></script> 
    <script src="js/main.js"></script> </body>

</html>