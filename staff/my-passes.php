<?php
session_start();
error_reporting(0); // For production, consider changing to error_reporting(E_ALL) during development.
include('includes/dbconnection.php'); // Rekebisha njia ya dbconnection.php

// Access Control: Hakikisha mtumiaji amelogin na ana role inayostahiki
$allowed_roles = ['HoD', 'Dean', 'Accountant', 'Registrar'];
if (strlen($_SESSION['avmsaid'] == 0) || !in_array($_SESSION['role_as'], $allowed_roles)) {
    header('location:logout.php');
    exit();
}

// Pata DepartmentID na Department Name ya mtumiaji aliyelogin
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
    echo "<script>alert('Your account is not assigned to a department or department details are missing. Please contact administrator.');</script>";
    echo "<script>window.location.href='dashboard.php';</script>";
    exit();
}

// Punguza jina la department kwa ajili ya kutumika kwenye SQL query
$deptNameToFilter = mysqli_real_escape_string($con, $loggedInDepartmentName);

// Delete Pass functionality (Only Admin should usually have this)
// For HoD/Dean/Accountant/Registrar, we usually don't allow pass deletion from their side.
// If you still want to allow them to delete passes within their department, uncomment and modify this block.
/*
if (isset($_GET['pid'])) {
    $pid = intval($_GET['pid']);
    // IMPORTANT: Add department check here for security
    $check_pass_stmt = mysqli_prepare($con, "SELECT ID FROM tblvisitorpass WHERE ID = ? AND department_name = ?");
    mysqli_stmt_bind_param($check_pass_stmt, "is", $pid, $deptNameToFilter);
    mysqli_stmt_execute($check_pass_stmt);
    mysqli_stmt_store_result($check_pass_stmt);

    if (mysqli_stmt_num_rows($check_pass_stmt) > 0) {
        $stmt = mysqli_prepare($con, "DELETE FROM tblvisitorpass WHERE ID = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $pid);
            $query_executed = mysqli_stmt_execute($stmt);
            if ($query_executed) {
                echo "<script>alert('Pass deleted successfully');</script>";
            } else {
                echo "<script>alert('Something Went wrong during deletion. Please try again. Error: " . mysqli_error($con) . "');</script>";
            }
            mysqli_stmt_close($stmt);
        } else {
            echo "<script>alert('Database statement preparation failed for deletion. Error: " . mysqli_error($con) . "');</script>";
        }
    } else {
        echo "<script>alert('You do not have permission to delete this pass or pass not found in your department.');</script>";
    }
    mysqli_stmt_close($check_pass_stmt);
    echo "<script>window.location.href = 'my-passes.php'</script>";
    exit;
}
*/
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="VAMS My Department Passes">
    <meta name="author" content="Your Name/Organisation">
    <meta name="keywords" content="VAMS, Visitor, Passes, Management">

    <title>VAMS | My Department Passes</title>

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
                                    <h3 align="center">Manage Passes for <?php echo htmlspecialchars($loggedInDepartmentName); ?> Department</h3>
                                    <hr />
                                    <table class="table table-borderless table-striped table-earning">
                                        <thead>
                                            <tr>
                                                <th>S.NO</th>
                                                <th>Pass No.</th>
                                                <th>Visitor Name</th>
                                                <th>Category</th>
                                                <th>Department Name</th>
                                                <th>Current Status</th>
                                                <th>Entry Time (Today)</th>
                                                <th>Exit Time (Today)</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // Query to fetch passes specific to the logged-in user's department
                                            // and their latest log for today
                                            $ret = mysqli_query($con, "
                                                SELECT
                                                    vp.*,
                                                    log.time_in,
                                                    log.time_out,
                                                    log.approval_status_in
                                                FROM tblvisitorpass vp
                                                LEFT JOIN tblpassvisits_log log
                                                    ON vp.ID = log.passID
                                                    AND DATE(log.log_date) = CURDATE()
                                                WHERE vp.department_name = '$deptNameToFilter'
                                                ORDER BY vp.creationDate DESC
                                            ");
                                            $cnt = 1;
                                            while ($row = mysqli_fetch_array($ret)) {
                                                $passID = htmlspecialchars($row['ID']);
                                                $current_status = "Not Yet Entered Today";
                                                $entry_time_today = "N/A";
                                                $exit_time_today = "N/A";
                                                $status_badge_class = "badge-info";

                                                if (!empty($row['time_in'])) {
                                                    $entry_time_today = date('Y-m-d H:i:s', strtotime($row['time_in']));
                                                    if (empty($row['time_out'])) {
                                                        $current_status = "Currently In";
                                                        $status_badge_class = "badge-success";
                                                    } else {
                                                        $current_status = "Checked Out Today";
                                                        $exit_time_today = date('Y-m-d H:i:s', strtotime($row['time_out']));
                                                        $status_badge_class = "badge-secondary";
                                                    }
                                                }
                                                // Handle rejected status if applicable (though logs are typically for approved entries)
                                                if ($row['approval_status_in'] == 'Rejected') {
                                                    $current_status = "Entry Rejected Today";
                                                    $status_badge_class = "badge-danger";
                                                }
                                            ?>
                                                <tr>
                                                    <td><?php echo $cnt;?></td>
                                                    <td><?php echo htmlspecialchars($row['passnumber']);?></td>
                                                    <td><?php echo htmlspecialchars($row['VisitorName']);?></td>
                                                    <td><?php echo htmlspecialchars($row['categoryName']);?></td>
                                                    <td><?php echo htmlspecialchars($row['department_name']);?></td>
                                                    <td><span class="badge <?php echo $status_badge_class; ?>"><?php echo $current_status; ?></span></td>
                                                    <td><?php echo $entry_time_today;?></td>
                                                    <td><?php echo $exit_time_today;?></td>
                                                    <td>
                                                        <a href="manage-pass-log.php?passid=<?php echo $passID;?>" class="btn btn-info btn-sm">Manage Log</a>
                                                        </td>
                                                </tr>
                                            <?php
                                                $cnt++;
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

    <script src="vendor/jquery-3.2.1.min.js"></script> <script src="vendor/bootstrap-4.1/popper.min.js"></script> <script src="vendor/bootstrap-4.1/bootstrap.min.js"></script> <script src="vendor/slick/slick.min.js"></script> <script src="vendor/wow/wow.min.js"></script> <script src="vendor/animsition/animsition.min.js"></script> <script src="vendor/bootstrap-progressbar/bootstrap-progressbar-3.3.4.min.js"></script> <script src="vendor/counter-up/jquery.waypoints.min.js"></script> <script src="vendor/counter-up/jquery.counterup.min.js"></script> <script src="vendor/circle-progress/circle-progress.min.js"></script> <script src="vendor/perfect-scrollbar/perfect-scrollbar.js"></script> <script src="vendor/chartjs/Chart.bundle.min.js"></script> <script src="vendor/select2/select2.min.js"></script> <script src="js/main.js"></script> </body>
</html>