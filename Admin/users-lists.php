<?php
session_start();
error_reporting(0); // For production, consider error_reporting(E_ALL) during development.
include('includes/dbconnection.php');

if (strlen($_SESSION['avmsaid'] == 0)) {
    header('location:logout.php');
    exit;
} else {
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="VAMS Users List">
    <meta name="author" content="Your Name/Organisation">
    <meta name="keywords" content="VAMS, Users, List, Management">

    <title>VAMS :: Users Lists</title>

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
                                <div class="table-responsive table--no-card m-b-30">
                                    <h3 align="center">Manage Users</h3>
                                    <hr />
                                    <table class="table table-borderless table-striped table-earning">
                                        <thead>
                                            <tr>
                                                <th width="10">S.NO</th>
                                                <th>FullName</th>
                                                <th>Username</th>
                                                <th>Email</th>
                                                <th>Phone Number</th>
                                                <th>Role</th>
                                                <th>Department Name</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // CORRECTED SQL query to join tbladmin with tbldepartment
                                            $ret = mysqli_query($con, "
                                                SELECT
                                                    a.ID,
                                                    a.AdminName,
                                                    a.UserName,
                                                    a.Email,
                                                    a.MobileNumber,
                                                    a.role_as,
                                                    d.departmentName  -- Fetching 'departmentName' from 'tbldepartment'
                                                FROM tbladmin a
                                                LEFT JOIN tbldepartment d ON a.DepartmentID = d.id -- Corrected join condition (DepartmentID from tbladmin, id from tbldepartment)
                                                ORDER BY a.AdminName ASC
                                            ");
                                            $cnt = 1;
                                            while ($row = mysqli_fetch_array($ret)) {
                                            ?>
                                            <tr>
                                                <td><?php echo $cnt;?></td>
                                                <td><?php echo htmlspecialchars($row['AdminName']);?></td>
                                                <td><?php echo htmlspecialchars($row['UserName']);?></td>
                                                <td><?php echo htmlspecialchars($row['Email']);?></td>
                                                <td><?php echo htmlspecialchars($row['MobileNumber']);?></td>
                                                <td><?php echo htmlspecialchars($row['role_as']);?></td>
                                                <td><?php echo htmlspecialchars($row['departmentName'] ?? 'N/A');?></td> <td><a href="user-detail.php?user_id=<?php echo htmlspecialchars($row['ID']);?>" title="View Full Details" class="btn btn-primary">Edit Details</a></td>
                                            </tr>
                                            <?php
                                                $cnt=$cnt+1;
                                            }?>
                                        </tbody>
                                    </table>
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
    <script src="vendor/bootstrap-progressbar/bootstrap-progressbar-3.3.4.min.css"></script>
    <script src="vendor/counter-up/jquery.waypoints.min.js"></script>
    <script src="vendor/counter-up/jquery.counterup.min.js"></script>
    <script src="vendor/circle-progress/circle-progress.min.js"></script>
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="vendor/chartjs/Chart.bundle.min.js"></script>
    <script src="vendor/select2/select2.min.js"></script>

    <script src="js/main.js"></script>

</body>

</html>
<?php } ?>