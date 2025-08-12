<?php
session_start();
// Change E_ALL for debugging, 0 for production
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('includes/dbconnection.php'); // Ensure this path is correct

// Access Control: Ensure user is logged in and has the appropriate role
$allowed_roles = ['HoD', 'Dean', 'Accountant', 'Registrar'];

// Corrected session ID check and role check
if (empty($_SESSION['avmsaid']) || !in_array(($_SESSION['role_as'] ?? ''), $allowed_roles)) {
    header('location:logout.php');
    exit();
}

// Get the DepartmentID and Department Name of the logged-in user
$loggedInDepartmentID = $_SESSION['departmentid'] ?? null;
$loggedInDepartmentName = '';

if ($loggedInDepartmentID) {
    $stmt_dept = mysqli_prepare($con, "SELECT departmentName FROM tbldepartment WHERE id = ?");
    if ($stmt_dept) {
        mysqli_stmt_bind_param($stmt_dept, "i", $loggedInDepartmentID);
        mysqli_stmt_execute($stmt_dept);
        $result_dept = mysqli_stmt_get_result($stmt_dept);
        $row_dept = mysqli_fetch_assoc($result_dept);
        if ($row_dept) {
            $loggedInDepartmentName = $row_dept['departmentName'];
        } else {
            // Echo this for debugging during development, remove for production
            // echo "<p style='color:red;'>Error: Could not find department name for ID: " . htmlspecialchars($loggedInDepartmentID) . "</p>";
        }
        mysqli_stmt_close($stmt_dept);
    } else {
        // Echo this for debugging during development, remove for production
        // echo "<p style='color:red;'>Error preparing department query: " . mysqli_error($con) . "</p>";
    }
}

// Ensure pass ID is in the URL
$passID = $_GET['passid'] ?? '';
if (empty($passID)) {
    echo "<script>alert('Pass ID not provided.');</script>";
    echo "<script>window.location.href='my-passes.php';</script>";
    exit();
}

// Escape the department name for use in the SQL query
$deptNameToFilter = mysqli_real_escape_string($con, $loggedInDepartmentName);

// Get pass information and ensure it is related to the logged-in user's department
$stmt_pass = mysqli_prepare($con, "SELECT *, passDetails AS WhomtoMeet FROM tblvisitorpass WHERE ID = ? AND department_name = ?");

if ($stmt_pass) {
    mysqli_stmt_bind_param($stmt_pass, "is", $passID, $deptNameToFilter);
    if (!mysqli_stmt_execute($stmt_pass)) {
        // Echo this for debugging during development, remove for production
        // echo "<p style='color:red;'>Error executing pass details query: " . mysqli_stmt_error($stmt_pass) . "</p>";
    }
    $result_pass = mysqli_stmt_get_result($stmt_pass);
    $pass_details = mysqli_fetch_array($result_pass);
    mysqli_stmt_close($stmt_pass);
} else {
    // Echo this for debugging during development, remove for production
    // echo "<p style='color:red;'>Error preparing pass details query: " . mysqli_error($con) . "</p>";
    $pass_details = null;
}

if (!$pass_details) {
    echo "<script>alert('Pass not found or you do not have permission to manage this pass. Check department match and pass ID.');</script>";
    echo "<script>window.location.href='my-passes.php';</script>";
    exit();
}

// Get today's log for this pass
$current_log = null;
$stmt_log = mysqli_prepare($con, "SELECT * FROM tblpassvisits_log WHERE passID = ? AND DATE(log_date) = CURDATE() ORDER BY logID DESC LIMIT 1");
if ($stmt_log) {
    mysqli_stmt_bind_param($stmt_log, "i", $passID);
    if (!mysqli_stmt_execute($stmt_log)) {
        // Echo this for debugging during development, remove for production
        // echo "<p style='color:red;'>Error executing log query: " . mysqli_stmt_error($stmt_log) . "</p>";
    }
    $result_log = mysqli_stmt_get_result($stmt_log);
    $current_log = mysqli_fetch_array($result_log);
    mysqli_stmt_close($stmt_log);
} else {
    // Echo this for debugging during development, remove for production
    // echo "<p style='color:red;'>Error preparing log query: " . mysqli_error($con) . "</p>";
}

$msg = ''; // Initialize message

// Handle Form Submissions
// 1. Submit Check-in
if (isset($_POST['submit_entry'])) {
    $approval_status_in = $_POST['approval_status_in'];
    $approved_by_in = $_SESSION['adminname'] ?? 'System'; // Logged-in user's name

    // Ensure there's no unchecked-out entry for today
    if ($current_log && empty($current_log['time_out'])) {
        $msg = "This visitor has already checked in today and has not yet checked out.";
    } else {
        $stmt_insert_log = mysqli_prepare($con, "INSERT INTO tblpassvisits_log (passID, visitorName, department_name, whomtomeet, log_date, time_in, approval_status_in, approved_by_in) VALUES (?, ?, ?, ?, CURDATE(), NOW(), ?, ?)");
        if ($stmt_insert_log) {
            mysqli_stmt_bind_param($stmt_insert_log, "isssss", $passID, $pass_details['VisitorName'], $pass_details['department_name'], $pass_details['Whomtomeet'], $approval_status_in, $approved_by_in);
            if (mysqli_stmt_execute($stmt_insert_log)) {
                $msg = "Visitor check-in recorded successfully.";
                // Refresh log data after insert
                $stmt_log_refresh = mysqli_prepare($con, "SELECT * FROM tblpassvisits_log WHERE passID = ? AND DATE(log_date) = CURDATE() ORDER BY logID DESC LIMIT 1");
                if ($stmt_log_refresh) {
                    mysqli_stmt_bind_param($stmt_log_refresh, "i", $passID);
                    mysqli_stmt_execute($stmt_log_refresh);
                    $result_log_refresh = mysqli_stmt_get_result($stmt_log_refresh);
                    $current_log = mysqli_fetch_array($result_log_refresh);
                    mysqli_stmt_close($stmt_log_refresh);
                }
            } else {
                $msg = "There was a problem recording visitor check-in: " . mysqli_stmt_error($stmt_insert_log);
            }
            mysqli_stmt_close($stmt_insert_log);
        } else {
            $msg = "Failed to prepare check-in statement: " . mysqli_error($con);
        }
    }
}

// 2. Submit Check-out
if (isset($_POST['submit_exit'])) {
    $remark = trim($_POST['remark'] ?? '');
    $approved_by_out = $_SESSION['adminname'] ?? 'System';

    if (empty($remark)) {
        $msg = "Please enter exit remarks.";
    } elseif ($current_log && !empty($current_log['time_in']) && empty($current_log['time_out'])) {
        $stmt_update_log = mysqli_prepare($con, "UPDATE tblpassvisits_log SET time_out = NOW(), approved_by_out = ?, remark = ?, approval_status_out = 'Approved' WHERE logID = ?");
        if ($stmt_update_log) {
            mysqli_stmt_bind_param($stmt_update_log, "ssi", $approved_by_out, $remark, $current_log['logID']);
            if (mysqli_stmt_execute($stmt_update_log)) {
                if (mysqli_stmt_affected_rows($stmt_update_log) > 0) {
                    $msg = "Visitor check-out recorded successfully!";
                    // Refresh log data after update
                    $stmt_log_refresh = mysqli_prepare($con, "SELECT * FROM tblpassvisits_log WHERE passID = ? AND DATE(log_date) = CURDATE() ORDER BY logID DESC LIMIT 1");
                    if ($stmt_log_refresh) {
                        mysqli_stmt_bind_param($stmt_log_refresh, "i", $passID);
                        mysqli_stmt_execute($stmt_log_refresh);
                        $result_log_refresh = mysqli_stmt_get_result($stmt_log_refresh);
                        $current_log = mysqli_fetch_array($result_log_refresh);
                        mysqli_stmt_close($stmt_log_refresh);
                    }
                } else {
                    $msg = "No log updated. Visitor might not have checked in or already checked out.";
                }
            } else {
                $msg = "There was a problem recording visitor check-out: " . mysqli_stmt_error($stmt_update_log);
            }
            mysqli_stmt_close($stmt_update_log);
        } else {
            $msg = "Failed to prepare check-out statement: " . mysqli_error($con);
        }
    } else {
        $msg = "Visitor has not checked in today or has already checked out.";
    }
}

// Get full log history for this pass
$full_log_entries = [];
if ($passID) {
    $full_log_ret = mysqli_query($con, "SELECT * FROM tblpassvisits_log WHERE passID = '$passID' ORDER BY log_date DESC, time_in DESC");
    if ($full_log_ret) {
        while ($log_row = mysqli_fetch_array($full_log_ret)) {
            $full_log_entries[] = $log_row;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>VAMS | Manage Pass Log</title>
    <link href="css/font-face.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet" media="all">
    <link href="vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">
    <link href="vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet" media="all">
    <link href="vendor/animsition/animsition.min.css" rel="stylesheet" media="all">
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
                                        <strong>Manage Log for Pass No: <?php echo htmlspecialchars($pass_details['passnumber'] ?? 'N/A'); ?></strong>
                                    </div>
                                    <div class="card-body card-block">
                                        <?php if ($msg) { ?>
                                            <p style="font-size:16px; color:<?php echo (strpos($msg, 'problem') !== false || strpos($msg, 'Invalid') !== false || strpos($msg, 'not found') !== false) ? 'red' : 'green'; ?>" align="center"> <?php echo $msg; ?> </p>
                                        <?php } ?>

                                        <?php if ($pass_details) { ?>
                                            <h4 class="mb-3">Pass Details</h4>
                                            <table class="table table-bordered mb-4">
                                                <tr><th>Visitor Name</th><td><?php echo htmlspecialchars($pass_details['VisitorName']); ?></td><th>Category</th><td><?php echo htmlspecialchars($pass_details['categoryName']); ?></td></tr>
                                                <tr><th>Mobile Number</th><td><?php echo htmlspecialchars($pass_details['MobileNumber']); ?></td><th>Address</th><td><?php echo htmlspecialchars($pass_details['Address']); ?></td></tr>
                                                <tr><th>Department</th><td><?php echo htmlspecialchars($pass_details['department_name']); ?></td></tr>
                                                <tr><th>Created On</th><td><?php echo htmlspecialchars($pass_details['creationDate']); ?></td><th>Valid From</th><td><?php echo htmlspecialchars($pass_details['fromDate']); ?></td></tr>
                                                <tr><th>Valid To</th><td colspan="3"><?php echo htmlspecialchars($pass_details['toDate']); ?></td></tr>
                                            </table>

                                            <h4 class="mb-3">Today's Actions</h4>
                                            <?php
                                            // Determine current status for today
                                            $is_checked_in = ($current_log && !empty($current_log['time_in']) && empty($current_log['time_out']));
                                            $is_checked_out = ($current_log && !empty($current_log['time_in']) && !empty($current_log['time_out']));

                                            if ($is_checked_in) {
                                                // Currently Checked In
                                            ?>
                                                <div class="alert alert-success">Visitor is currently **CHECKED IN** since <?php echo date('Y-m-d H:i:s', strtotime($current_log['time_in'])); ?>.</div>
                                                <form method="post" action="">
                                                    <div class="row form-group">
                                                        <div class="col col-md-3"><label for="remark" class="form-control-label">Exit Remarks:</label></div>
                                                        <div class="col-12 col-md-9"><textarea name="remark" id="remark" rows="3" class="form-control" placeholder="Enter exit remarks" required></textarea></div>
                                                    </div>
                                                    <div class="text-center">
                                                        <button type="submit" name="submit_exit" class="btn btn-primary btn-sm">Record Exit</button>
                                                    </div>
                                                </form>
                                            <?php
                                            } elseif ($is_checked_out) {
                                                // Already Checked Out Today
                                            ?>
                                                <div class="alert alert-secondary">Visitor **CHECKED OUT** today at <?php echo date('Y-m-d H:i:s', strtotime($current_log['time_out'])); ?>.</div>
                                                <p>Remarks: <?php echo htmlspecialchars($current_log['remark'] ?? 'N/A'); ?></p>
                                            <?php
                                            } else {
                                                // Not yet checked in today
                                            ?>
                                                <div class="alert alert-info">Visitor **NOT YET CHECKED IN** today.</div>
                                                <form method="post" action="">
                                                    <input type="hidden" name="approval_status_in" value="Approved">
                                                    <div class="text-center">
                                                        <button type="submit" name="submit_entry" class="btn btn-success btn-sm">Record Check-in</button>
                                                    </div>
                                                </form>
                                            <?php
                                            }
                                            ?>

                                            <h4 class="mt-5 mb-3">Full Pass Log History</h4>
                                            <?php if (!empty($full_log_entries)) { ?>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-striped">
                                                        <thead>
                                                            <tr>
                                                                <th>Date</th>
                                                                <th>Check-in Time</th>
                                                                <th>Check-out Time</th>
                                                                <th>Approved by (Check-in)</th>
                                                                <th>Approved by (Check-out)</th>
                                                                <th>Remarks</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($full_log_entries as $log) { ?>
                                                                <tr>
                                                                    <td><?php echo htmlspecialchars($log['log_date']); ?></td>
                                                                    <td><?php echo htmlspecialchars($log['time_in'] ?? 'N/A'); ?></td>
                                                                    <td><?php echo htmlspecialchars($log['time_out'] ?? 'N/A'); ?></td>
                                                                    <td><?php echo htmlspecialchars($log['approved_by_in'] ?? 'N/A'); ?></td>
                                                                    <td><?php echo htmlspecialchars($log['approved_by_out'] ?? 'N/A'); ?></td>
                                                                    <td><?php echo htmlspecialchars($log['remark'] ?? 'N/A'); ?></td>
                                                                </tr>
                                                            <?php } ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            <?php } else { ?>
                                                <p class="text-center text-muted">No log entries found for this pass yet.</p>
                                            <?php } ?>

                                        <?php } else { ?>
                                            <p class="text-center text-danger">Pass information not found or Invalid Pass ID.</p>
                                        <?php } ?>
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
    <script src="vendor/circle-progress/circle-progress.min.js"></script>
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="vendor/chartjs/Chart.bundle.min.js"></script>
    <script src="vendor/select2/select2.min.js"></script>
    <script src="js/main.js"></script>

</body>
</html>