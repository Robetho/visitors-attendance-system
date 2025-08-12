<?php
session_start();
error_reporting(0); // Set to E_ALL for debugging, 0 for production

include('includes/dbconnection.php'); // Assuming this path is correct for the Admin folder

// Access Control: Check if admin is logged in
if (strlen($_SESSION['avmsaid'] == 0)) {
    header('location:logout.php');
    exit;
} else {
    $passID = $_GET['passid'] ?? null;
    $msg = "";

    // Validate passID
    if (!is_numeric($passID)) {
        $msg = "Invalid Pass ID.";
        $passID = null; // Ensure passID is null if invalid
    } else {
        $passID = (int)$passID;
    }

    // Fetch pass details and its log entries for display
    $pass_details = null;
    $log_entries = [];
    if ($passID) {
        // Corrected: Use passDetails in the display table as well
        $pass_query = mysqli_query($con, "SELECT *, passDetails AS WhomtoMeet FROM tblvisitorpass WHERE ID = '$passID'"); // Alias passDetails to WhomtoMeet for display consistency
        $pass_details = mysqli_fetch_array($pass_query);

        if ($pass_details) {
            // Fetch all log entries for this pass
            $log_query = mysqli_query($con, "SELECT * FROM tblpassvisits_log WHERE passID = '$passID' ORDER BY log_date DESC, time_in DESC");
            while ($log_row = mysqli_fetch_array($log_query)) {
                $log_entries[] = $log_row;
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
                                            <p style="font-size:16px; color:red" align="center"> <?php echo $msg; ?> </p>
                                        <?php } ?>

                                        <?php if ($pass_details) { ?>
                                            <h4 class="mb-3">Pass Details</h4>
                                            <table class="table table-bordered mb-4">
                                                <tr><th>Visitor Name</th><td><?php echo htmlspecialchars($pass_details['VisitorName']); ?></td><th>Category</th><td><?php echo htmlspecialchars($pass_details['categoryName']); ?></td></tr>
                                                <tr><th>Mobile Number</th><td><?php echo htmlspecialchars($pass_details['MobileNumber']); ?></td><th>Address</th><td><?php echo htmlspecialchars($pass_details['Address']); ?></td></tr>
                                                <tr><th>Department</th><td><?php echo htmlspecialchars($pass_details['department_name']); ?></td><th>Whom to Meet</th><td><?php echo htmlspecialchars($pass_details['WhomtoMeet']); ?></td></tr>
                                                <tr><th>Created On</th><td><?php echo htmlspecialchars($pass_details['creationDate']); ?></td><th>Valid From</th><td><?php echo htmlspecialchars($pass_details['fromDate']); ?></td></tr>
                                                <tr><th>Valid To</th><td colspan="3"><?php echo htmlspecialchars($pass_details['toDate']); ?></td></tr>
                                            </table>

                                            <h4 class="mt-5 mb-3">Full Pass Log History</h4>
                                            <?php if (!empty($log_entries)) { ?>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-striped">
                                                        <thead>
                                                            <tr>
                                                                <th>Date</th>
                                                                <th>Entry Time</th>
                                                                <th>Exit Time</th>
                                                                <th>Approved By (Entry)</th>
                                                                <th>Approved By (Exit)</th>
                                                                <th>Entry Status</th>
                                                                <th>Exit Status</th>
                                                                <th>Remark</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($log_entries as $log) { ?>
                                                                <tr>
                                                                    <td><?php echo htmlspecialchars($log['log_date']); ?></td>
                                                                    <td><?php echo htmlspecialchars($log['time_in'] ?? 'N/A'); ?></td>
                                                                    <td><?php echo htmlspecialchars($log['time_out'] ?? 'N/A'); ?></td>
                                                                    <td><?php echo htmlspecialchars($log['approved_by_in'] ?? 'N/A'); ?></td>
                                                                    <td><?php echo htmlspecialchars($log['approved_by_out'] ?? 'N/A'); ?></td>
                                                                    <td><span class="badge <?php echo ($log['approval_status_in'] == 'Approved' ? 'badge-success' : ($log['approval_status_in'] == 'Rejected' ? 'badge-danger' : 'badge-warning')); ?>"><?php echo htmlspecialchars($log['approval_status_in']); ?></span></td>
                                                                    <td><span class="badge <?php echo ($log['approval_status_out'] == 'Approved' ? 'badge-success' : ($log['approval_status_out'] == 'Rejected' ? 'badge-danger' : 'badge-warning')); ?>"><?php echo htmlspecialchars($log['approval_status_out']); ?></span></td>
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
                                            <p class="text-center text-danger">Pass details not found or invalid Pass ID.</p>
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
<?php } ?>