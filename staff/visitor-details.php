<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php'); // Rekebisha njia ya dbconnection.php

// Hakikisha mtumiaji amelogin
if (strlen($_SESSION['avmsaid'] == 0)) {
    header('location:logout.php');
    exit();
}

$current_role = $_SESSION['role_as'] ?? '';
$loggedInUserID = $_SESSION['avmsaid']; // Get the ID of the logged-in user
$loggedInDepartmentName = $_SESSION['departmentid'] ? (mysqli_fetch_assoc(mysqli_query($con, "SELECT departmentName FROM tbldepartment WHERE id = '{$_SESSION['departmentid']}'"))['departmentName'] ?? '') : '';


// Logic ya ku-handle Remark/Outing na Approval
$eid = $_GET['editid'] ?? ''; // Get visitor ID from URL

// Hakikisha ID ipo
if (empty($eid)) {
    echo "<script>alert('Visitor ID not provided.');</script>";
    echo "<script>window.location.href='dashboard.php';</script>"; // Au rudisha kwenye manage visitors
    exit();
}

// Fetch current visitor details to check existing status and department
$ret_visitor = mysqli_query($con, "SELECT * FROM tblvisitor WHERE ID='$eid'");
$visitor_data = mysqli_fetch_array($ret_visitor);

// Redirect if visitor not found
if (!$visitor_data) {
    echo "<script>alert('Visitor not found.');</script>";
    echo "<script>window.location.href='dashboard.php';</script>";
    exit();
}

// Access Control for viewing and updating details
$can_view = false;
$can_update_remark = false; // Only Admin or Visitor_reg
$can_approve_reject = false; // Only HoD, Dean, Accountant, Registrar for their department's visitors

if ($current_role === 'Admin' || $current_role === 'Visitor_reg') {
    $can_view = true;
    $can_update_remark = true; // Admins and Visitor Registrars can mark visitors out
} elseif (in_array($current_role, ['HoD', 'Dean', 'Accountant', 'Registrar'])) {
    // Staff can only view/approve/reject visitors for their department
    if ($visitor_data['department_name'] === $loggedInDepartmentName) {
        $can_view = true;
        $can_approve_reject = true; // Staff can approve/reject visitors for their department
    }
}

if (!$can_view) {
    echo "<script>alert('You do not have permission to view this visitor\'s details.');</script>";
    echo "<script>window.location.href='dashboard.php';</script>";
    exit();
}


// Handle Remark/Outing Submission
if (isset($_POST['submit_remark']) && $can_update_remark) {
    $remark = $_POST['remark'];
    $query = mysqli_query($con, "UPDATE tblvisitor SET remark='$remark', outtime=NOW() WHERE ID='$eid'");
    if ($query) {
        $msg = "Visitor's Outing Remark and Time has been Updated.";
    } else {
        $msg = "Something Went Wrong. Please try again";
    }
}

// Handle Approval/Rejection Submission
if (isset($_POST['submit_approval']) && $can_approve_reject) {
    $approval_status = $_POST['approval_status']; // 'Approved' or 'Rejected'
    $approved_by = $_SESSION['avmsaname']; // Name of the logged-in user who approved/rejected
    $query_approval = mysqli_query($con, "UPDATE tblvisitor SET approval_status='$approval_status', approved_by='$approved_by' WHERE ID='$eid'");

    if ($query_approval) {
        $msg = "Visitor Approval Status has been Updated to " . $approval_status . ".";
    } else {
        $msg = "Something Went Wrong with approval update. Please try again";
    }
}

// Re-fetch visitor data after potential updates
$ret_visitor = mysqli_query($con, "SELECT * FROM tblvisitor WHERE ID='$eid'");
$visitor_data = mysqli_fetch_array($ret_visitor);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>VAMS Visitors Details</title>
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
                                        <strong>Visitor</strong> Details
                                    </div>
                                    <div class="card-body card-block">
                                        <?php if(isset($msg) && $msg){ ?>
                                            <p style="font-size:16px; color:red" align="center"> <?php echo $msg; ?> </p>
                                        <?php } ?>

                                        <?php if ($visitor_data) { ?>
                                            <table border="1" class="table table-bordered mg-b-0">
                                                <tr>
                                                    <th colspan="4" style="color:blue">Visitor Details</th>
                                                </tr>
                                                <tr>
                                                    <th>Visitor ID</th>
                                                    <td><?php echo htmlspecialchars($visitor_data['ID']);?></td>
                                                    <th>Visitor Name</th>
                                                    <td><?php echo htmlspecialchars($visitor_data['VisitorName']);?></td>
                                                </tr>
                                                <tr>
                                                    <th>Mobile Number</th>
                                                    <td><?php echo htmlspecialchars($visitor_data['MobileNumber']);?></td>
                                                    <th>Address</th>
                                                    <td><?php echo htmlspecialchars($visitor_data['Address']);?></td>
                                                </tr>
                                                <tr>
                                                    <th>Category</th>
                                                    <td><?php echo htmlspecialchars($visitor_data['categoryName']);?></td>
                                                    <th>Entry Time</th>
                                                    <td><?php echo htmlspecialchars($visitor_data['EnterDate']);?></td>
                                                </tr>

                                                <tr>
                                                    <th colspan="4" style="color:blue">Whom to Meet Details</th>
                                                </tr>
                                                <tr>
                                                    <th>Department Name</th>
                                                    <td><?php echo htmlspecialchars($visitor_data['department_name']);?></td>
                                                    <th>Whom to Meet</th>
                                                    <td><?php echo htmlspecialchars($visitor_data['WhomtoMeet']);?></td>
                                                </tr>
                                                <tr>
                                                    <th>Reason to Meet</th>
                                                    <td colspan="3"><?php echo htmlspecialchars($visitor_data['ReasontoMeet']);?></td>
                                                </tr>
                                                <tr>
                                                    <th>Approval Status</th>
                                                    <td>
                                                        <span style="color:<?php
                                                            if ($visitor_data['approval_status'] == 'Approved') echo 'green';
                                                            else if ($visitor_data['approval_status'] == 'Rejected') echo 'red';
                                                            else echo 'orange'; // Assuming default 'Pending'
                                                        ?>">
                                                            <?php echo htmlspecialchars($visitor_data['approval_status'] ?: 'Pending'); ?>
                                                        </span>
                                                    </td>
                                                    <th>Approved By</th>
                                                    <td><?php echo htmlspecialchars($visitor_data['approved_by'] ?: 'N/A'); ?></td>
                                                </tr>

                                                <?php if($visitor_data['remark'] == ""){ ?>
                                                    <?php if ($can_update_remark) { // Only Admin or Visitor Registrar can add remark ?>
                                                    <form method="post">
                                                        <tr>
                                                            <th>Outing Remark :</th>
                                                            <td colspan="3">
                                                                <textarea name="remark" placeholder="Enter remark here" rows="6" cols="14" class="form-control wd-450" required="true"></textarea>
                                                            </td>
                                                        </tr>
                                                        <tr align="center">
                                                            <td colspan="4"><button type="submit" name="submit_remark" class="btn btn-primary btn-sm">Mark as Out</button></td>
                                                        </tr>
                                                    </form>
                                                    <?php } ?>
                                                <?php } else { ?>
                                                    <tr>
                                                        <th>Outing Remark</th>
                                                        <td><?php echo htmlspecialchars($visitor_data['remark']); ?></td>
                                                        <th>Out Time</th>
                                                        <td><?php echo htmlspecialchars($visitor_data['outtime']); ?></td>
                                                    </tr>
                                                <?php } ?>

                                                <?php
                                                // Approval/Rejection section for HoD, Dean, Accountant, Registrar
                                                if ($can_approve_reject && $visitor_data['approval_status'] === 'Pending') { ?>
                                                    <form method="post">
                                                        <tr>
                                                            <th>Action:</th>
                                                            <td colspan="3">
                                                                <select name="approval_status" class="form-control" required="true">
                                                                    <option value="">Select Action</option>
                                                                    <option value="Approved">Approve</option>
                                                                    <option value="Rejected">Reject</option>
                                                                </select>
                                                            </td>
                                                        </tr>
                                                        <tr align="center">
                                                            <td colspan="4"><button type="submit" name="submit_approval" class="btn btn-success btn-sm">Submit Action</button></td>
                                                        </tr>
                                                    </form>
                                                <?php } ?>

                                            </table>
                                        <?php } else { ?>
                                            <p class="text-center">No visitor details found for this ID.</p>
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
    <!-- <script src="vendor/circle-progress/circle-progress.min.js"></script> -->
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="vendor/chartjs/Chart.bundle.min.js"></script>
    <script src="vendor/select2/select2.min.js"></script>
    <script src="js/main.js"></script>

</body>
</html>