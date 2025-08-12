<?php
session_start();
error_reporting(0); // It's good practice to display errors during development (error_reporting(E_ALL)) and disable for production.
include('includes/dbconnection.php');

if (strlen($_SESSION['avmsaid'] == 0)) {
    header('location:logout.php');
} else {
    // Fetch categories from the database
    $categories = [];
    $cat_query = mysqli_query($con, "SELECT categoryName FROM tblcategory ORDER BY categoryName ASC");
    if ($cat_query) {
        while ($row = mysqli_fetch_array($cat_query)) {
            $categories[] = $row['categoryName'];
        }
    }

    // Fetch departments from the database
    $departments = [];
    $dept_query = mysqli_query($con, "SELECT DepartmentName FROM tbldepartment ORDER BY DepartmentName ASC");
    if ($dept_query) {
        while ($row = mysqli_fetch_array($dept_query)) {
            $departments[] = $row['DepartmentName'];
        }
    }

    // Handle form submission
    if (isset($_POST['submit'])) {
        // Retrieve form data
        $catname = $_POST['category'];
        $visname = $_POST['visname'];
        $mobnumber = $_POST['mobilenumber'];
        $add = $_POST['address'];
        $meeting_type = $_POST['meeting_type']; // 'department' or 'role'
        $reasontomeet = $_POST['reasontomeet'];

        $dept = $_POST['department_name'];
            $whomtomeet = $_POST['whomtomeet_department'];

        // // Determine WhomtoMeet and Department based on meeting_type
        // if ($meeting_type == 'department') {
        //     $dept = $_POST['department_name'];
        //     $whomtomeet = $_POST['whomtomeet_department'];
        // } else { // meeting_type == 'role'
        //     $whomtomeet = $_POST['whomtomeet_role'];
        //     $dept = ''; // Department is not applicable for general roles
        // }

        // Prepare and execute the SQL INSERT statement
        // IMPORTANT: Using prepared statements is crucial for security (to prevent SQL Injection).
        // The original code was vulnerable. This revised section uses prepared statements.
        $stmt = mysqli_prepare($con, "INSERT INTO tblvisitor(categoryName, VisitorName, MobileNumber, Address, WhomtoMeet, ReasontoMeet, department_name) VALUES(?, ?, ?, ?, ?, ?, ?)");

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssssss", $catname, $visname, $mobnumber, $add, $whomtomeet, $reasontomeet, $dept);
            $query_executed = mysqli_stmt_execute($stmt);

            if ($query_executed) {
                echo "<script>alert('Visitor Details added successfully');</script>";
                echo "<script>window.location.href = 'visitors-form.php'</script>";
            } else {
                echo "<script>alert('Something Went wrong. Please Try again. Error: " . mysqli_error($con) . "');</script>";
                // For debugging, you might log mysqli_error($con)
                echo "<script>window.location.href = 'visitors-form.php'</script>";
            }
            mysqli_stmt_close($stmt);
        } else {
            echo "<script>alert('Database statement preparation failed. Error: " . mysqli_error($con) . "');</script>";
            echo "<script>window.location.href = 'visitors-form.php'</script>";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Visitor Management System">
    <meta name="author" content="Your Name/Organisation">
    <meta name="keywords" content="VAMS, Visitor, Management, System">

    <title>VAMS Visitors Form</title>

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
                                        <strong>Add</strong> New Visitors
                                    </div>
                                    <div class="card-body card-block">
                                        <form action="" method="post" enctype="multipart/form-data" class="form-horizontal">
                                            <p style="font-size:16px; color:red" align="center"> <?php if(isset($msg)){ echo $msg; } ?> </p>
                                            
                                            <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="category-input" class="form-control-label">Category</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <select name="category" id="category-input" class="form-control" required>
                                                        <option value="">Select Category</option>
                                                        <?php foreach ($categories as $cat) { ?>
                                                            <option value="<?php echo htmlspecialchars($cat);?>"><?php echo htmlspecialchars($cat);?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="visname-input" class="form-control-label">Visitor Name</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input type="text" id="visname-input" name="visname" placeholder="Enter Visitor Name" class="form-control" required="true">
                                                </div>
                                            </div>
                                            
                                            <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="mobilenumber-input" class="form-control-label">Phone Number</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input type="text" id="mobilenumber-input" name="mobilenumber" placeholder="Enter Mobile Number" class="form-control" maxlength="10" pattern="[0-9]{10}" title="Please enter exactly 10 digits" required="true">
                                                </div>
                                            </div>
                                            
                                            <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="address-input" class="form-control-label">Address</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <textarea name="address" id="address-input" rows="4" placeholder="Enter Visitor Address..." class="form-control" required="true"></textarea>
                                                </div>
                                            </div>

                                            <!-- <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label class="form-control-label">Meeting Type</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <div class="form-check-inline form-check">
                                                        <label for="meeting_type_department" class="form-check-label mr-4">
                                                            <input type="radio" id="meeting_type_department" name="meeting_type" value="department" class="form-check-input" onchange="toggleMeetingFields()" checked>Specific Department/Person
                                                        </label>
                                                        <label for="meeting_type_role" class="form-check-label">
                                                            <input type="radio" id="meeting_type_role" name="meeting_type" value="role" class="form-check-input" onchange="toggleMeetingFields()">General Role (Dean, Registrar, etc.)
                                                        </label>
                                                    </div>
                                                </div>
                                            </div> -->

                                                <div class="row form-group">
                                                    <div class="col col-md-3">
                                                        <label for="department_name" class="form-control-label">Department Name</label>
                                                    </div>
                                                    <div class="col-12 col-md-9">
                                                        <select id="department_name" name="department_name" class="form-control">
                                                            <option value="">Select Department</option>
                                                            <?php foreach ($departments as $dept_name) { ?>
                                                                <option value="<?php echo htmlspecialchars($dept_name);?>"><?php echo htmlspecialchars($dept_name);?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="row form-group">
                                                    <div class="col col-md-3">
                                                        <label for="whomtomeet_department" class="form-control-label">Whom to Meet (in Dept.)</label>
                                                    </div>
                                                    <div class="col-12 col-md-9">
                                                        <input type="text" id="whomtomeet_department" name="whomtomeet_department" placeholder="Name of person in department" class="form-control">
                                                    </div>
                                                </div>

                                            <div id="role_meeting_fields" class="mt-3" style="display: none;">
                                                <div class="row form-group">
                                                    <div class="col col-md-3">
                                                        <label for="whomtomeet_role" class="form-control-label">Whom to Meet (Role)</label>
                                                    </div>
                                                    <div class="col-12 col-md-9">
                                                        <select id="whomtomeet_role" name="whomtomeet_role" class="form-control">
                                                            <option value="">Select Role</option>
                                                            <option value="Dean">Dean</option>
                                                            <option value="Registrar">Registrar</option>
                                                            <option value="Accountant">Accountant</option>
                                                            </select>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="reasontomeet-input" class="form-control-label">Reason To Meet</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input type="text" id="reasontomeet-input" name="reasontomeet" placeholder="Enter Reason To Meet" class="form-control" required="true">
                                                </div>
                                            </div>
                                            
                                            <div class="card-footer text-center">
                                                <button type="submit" name="submit" id="submit" class="btn btn-primary btn-sm">Add Visitor</button>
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
    <script src="vendor/circle-progress/circle-progress.min.js"></script>
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="vendor/chartjs/Chart.bundle.min.js"></script>
    <script src="vendor/select2/select2.min.js"></script>

    <script src="js/main.js"></script>

    <script>
        function toggleMeetingFields() {
            var departmentRadio = document.getElementById('meeting_type_department');
            var departmentFields = document.getElementById('department_meeting_fields');
            var roleFields = document.getElementById('role_meeting_fields');

            // Get references to all input elements that need to be managed
            var departmentSelect = document.getElementById('department_name');
            var whomToMeetDepartmentInput = document.getElementById('whomtomeet_department');
            var whomToMeetRoleSelect = document.getElementById('whomtomeet_role');

            if (departmentRadio.checked) {
                // If "Specific Department/Person" is selected
                departmentFields.style.display = 'flex'; // Show as flex to maintain Bootstrap row layout
                roleFields.style.display = 'none'; // Hide role fields

                // Set required for department-specific fields
                departmentSelect.setAttribute('required', 'true');
                whomtomeetDepartmentInput.setAttribute('required', 'true');

                // Remove required and clear values for role-specific fields
                whomToMeetRoleSelect.removeAttribute('required');
                whomToMeetRoleSelect.value = ''; // Clear selected value
            } else {
                // If "General Role" is selected
                departmentFields.style.display = 'none'; // Hide department fields
                roleFields.style.display = 'flex'; // Show role fields as flex

                // Remove required and clear values for department-specific fields
                departmentSelect.removeAttribute('required');
                departmentSelect.value = ''; // Clear selected value
                whomtomeetDepartmentInput.removeAttribute('required');
                whomtomeetDepartmentInput.value = ''; // Clear input value

                // Set required for role-specific fields
                whomToMeetRoleSelect.setAttribute('required', 'true');
            }
        }

        // Call the function when the DOM is fully loaded to set the initial state
        document.addEventListener('DOMContentLoaded', toggleMeetingFields);
    </script>

</body>

</html>
<?php } ?>