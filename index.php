<?php
session_start();
error_reporting();
include('assets/includes/dbconnection.php');

if(isset($_POST['login'])) {
    $adminuser = $_POST['username'];
    $password = $_POST['password'];

    // Use prepared statements for security
    $stmt = mysqli_prepare($con, "SELECT ID, AdminName, Password, DepartmentID, role_as FROM tbladmin WHERE UserName = ?");
    mysqli_stmt_bind_param($stmt, "s", $adminuser);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $ret = mysqli_fetch_assoc($result);
        $pass = md5($password); // Still using MD5 as per your current setup, but consider stronger hashing like password_hash() for new projects.

        if ($ret['Password'] === $pass) {
            // Set common session variables for all successful logins
            $_SESSION['avmsaid'] = $ret['ID'];
            $_SESSION['adminname'] = $ret['AdminName']; // Store admin name for display
            $_SESSION['role_as'] = $ret['role_as']; // Store the role
            $_SESSION['departmentid'] = $ret['DepartmentID']; // Store the department ID

            // Role-based redirection
            if ($ret['role_as'] === 'Admin') {
                header('location: Admin/dashboard.php');
                exit();
            } else if ($ret['role_as'] === 'Visitor_reg') {
                header('location: Visitors-registrer/dashboard.php');
                exit();
            } else if (in_array($ret['role_as'], ['HoD', 'Dean', 'Accountant', 'Registrar'])) {
                // Redirect all specific staff roles to the staff folder
                header('location: staff/dashboard.php'); // Redirect to the department-specific visitor list
                exit();
            } else {
                // Fallback for any other undefined roles that might exist in the database
                $msg = "Your role is not recognized for a specific dashboard. Please contact the administrator.";
            }
        } else {
            $msg = "Incorrect Password.";
        }
    } else {
        $msg = "Incorrect Username.";
    }
    mysqli_stmt_close($stmt); // Close the prepared statement
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Modern Visitor Attendance Management System (VAMS) - Secure Login">
    <meta name="author" content="Your Name/Organization">
    <meta name="keywords" content="VAMS, Visitor System, Attendance, Security, Management, Login">

    <title>VAMS Login - Welcome to the Advanced System</title>

    <link href="assets/css/font-face.css" rel="stylesheet" media="all">
    <link href="assets/vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <link href="assets/vendor/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet" media="all">
    <link href="assets/vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">

    <link href="assets/vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet" media="all">

    <link href="assets/vendor/wow/animate.css" rel="stylesheet" media="all">
    <link href="assets/vendor/css-hamburgers/hamburgers.min.css" rel="stylesheet" media="all">
    <link href="assets/vendor/slick/slick.css" rel="stylesheet" media="all">
    <link href="assets/vendor/select2/select2.min.css" rel="stylesheet" media="all">
    <link href="assets/vendor/perfect-scrollbar/perfect-scrollbar.css" rel="stylesheet" media="all">

    <link href="assets/css/theme.css" rel="stylesheet" media="all">

    <style>
        body {
            background-color: #f0f2f5; /* Light grey background */
        }
        .page-content--bge5 {
            background-image: url('https://images.unsplash.com/photo-1549923746-c50f8d384061?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'); /* A better-suited image */
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            position: relative;
            z-index: 1; /* Ensure overlay works */
        }
        .page-content--bge5::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.6); /* Dark overlay for text readability */
            z-index: -1;
        }

        .login-wrap {
            display: flex;
            flex-direction: row;
            max-width: 1000px; /* Increased max-width */
            width: 90%;
            background: #fff;
            box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.2); /* Stronger shadow */
            border-radius: 12px; /* More rounded corners */
            overflow: hidden;
        }

        .login-info {
            flex: 1;
            padding: 40px;
            background: linear-gradient(to bottom right, #007bff, #0056b3); /* Dynamic blue gradient */
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden; /* For any background patterns */
        }
        .login-info::before {
            content: '';
            position: absolute;
            top: -50px;
            left: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            transform: rotate(45deg);
        }
        .login-info::after {
            content: '';
            position: absolute;
            bottom: -50px;
            right: -50px;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            transform: rotate(-30deg);
        }

        .login-form-container {
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-info h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            font-weight: 700;
            line-height: 1.2;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
        }

        .login-info p {
            font-size: 1.15rem;
            line-height: 1.7;
            margin-bottom: 30px;
            opacity: 0.9;
        }
        
        .login-info .features-list {
            list-style: none;
            padding: 0;
            margin-bottom: 30px;
            width: 80%; /* Constrain width for better readability */
            max-width: 300px;
        }

        .login-info .features-list li {
            margin-bottom: 12px;
            font-size: 1.05rem;
            display: flex;
            align-items: center;
            justify-content: flex-start; /* Align left */
            text-align: left;
        }

        .login-info .features-list li i {
            margin-right: 15px;
            font-size: 1.5rem;
            color: #ffc107; /* Accent color for icons */
        }
        .login-info .cta-text {
            font-size: 1rem;
            opacity: 0.9;
            font-style: italic;
        }

        .login-logo {
            margin-bottom: 35px;
            text-align: center;
        }

        .login-logo a {
            font-size: 32px !important; /* Make logo text bigger */
            font-weight: 800;
            color: #333;
            text-decoration: none;
            display: block; /* Allows for line breaks */
        }
        .login-logo span {
            font-size: 18px; /* Smaller for the descriptive part */
            display: block;
            margin-top: 5px;
            color: #666;
            font-weight: 500;
        }

        .login-form .form-group {
            margin-bottom: 28px;
        }

        .login-form label {
            font-weight: 600;
            color: #444;
            margin-bottom: 8px;
            display: block;
        }

        .au-input--full {
            border-radius: 8px; /* More rounded inputs */
            border: 1px solid #c9d0da;
            padding: 14px 18px;
            font-size: 1rem;
            width: 100%;
            box-sizing: border-box; /* Include padding in width */
        }
        .au-input--full:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
            outline: none;
        }

        .au-btn--green {
            background-color: #007bff; /* Primary blue for button */
            border-color: #007bff;
            padding: 14px 25px;
            font-size: 1.15rem;
            font-weight: 600;
            border-radius: 8px;
            transition: background-color 0.3s ease, transform 0.2s ease;
            width: 100%;
        }

        .au-btn--green:hover {
            background-color: #0056b3;
            border-color: #0056b3;
            transform: translateY(-2px); /* Slight lift on hover */
        }

        .login-form .forget-pass {
            text-align: center;
            margin-top: 20px;
        }

        .login-form .forget-pass a {
            color: #007bff;
            font-size: 0.95rem;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .login-form .forget-pass a:hover {
            color: #0056b3;
            text-decoration: underline;
        }

        .alert-danger {
            margin-top: 15px;
            padding: 12px;
            border-radius: 8px;
            font-size: 15px;
            text-align: center;
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }
        
        .remember-me {
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            font-size: 0.95rem;
            color: #555;
        }
        .remember-me input[type="checkbox"] {
            margin-right: 8px;
            cursor: pointer;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .login-wrap {
                flex-direction: column;
                width: 95%;
                margin: 20px auto;
            }
            .login-info, .login-form-container {
                padding: 30px;
            }
            .login-info {
                border-bottom-left-radius: 0;
                border-top-right-radius: 12px;
            }
            .login-info h2 {
                font-size: 2rem;
            }
            .login-info p {
                font-size: 1rem;
            }
            .login-info .features-list {
                width: 100%;
                max-width: none;
                text-align: center;
            }
            .login-info .features-list li {
                justify-content: center;
            }
            .login-logo a {
                font-size: 26px !important;
            }
            .login-logo span {
                font-size: 16px;
            }
        }
    </style>
</head>

<body class="animsition">
    <div class="page-wrapper">
        <div class="page-content--bge5">
            <div class="container">
                <div class="login-wrap">
                    <div class="login-info">
                        <h2><i class="fas fa-fingerprint"></i> Welcome to VAMS!</h2>
                        <p>
                            **The Modern Visitor Attendance Management System (VAMS)** simplifies and enhances the visitor check-in/check-out process for your organization. Efficiency and security first!
                        </p>
                        <ul class="features-list">
                            <li><i class="fas fa-user-check"></i> Easy and Fast Visitor Registration</li>
                            <li><i class="fas fa-lock"></i> Enhanced Entry/Exit Security</li>
                            <li><i class="fas fa-file-alt"></i> Detailed Reports and Attendance History</li>
                            <li><i class="fas fa-chart-bar"></i> Visitor Data Analysis</li>
                            <li><i class="fas fa-tablet-alt"></i> Compatibility with Different Devices (Mobile/Tablet Friendly)</li>
                        </ul>
                        <p class="cta-text">
                            Log in now to start managing your visitors quickly and reliably!
                        </p>
                    </div>

                    <div class="login-form-container">
                        <div class="login-content">
                            <div class="login-logo">
                                <a href="index.php">
                                    VAMS
                                    <span>Visitor Attendance Management System</span>
                                </a>
                            </div>

                            <?php if(isset($msg) && $msg){ ?>
                                <div class="alert alert-danger" role="alert">
                                    <?php echo $msg; ?>
                                </div>
                            <?php } ?>

                            <div class="login-form">
                                <form action="" method="post" name="login">
                                    <div class="form-group">
                                        <label for="username"><i class="fas fa-user"></i> Username</label>
                                        <input class="au-input au-input--full" type="text" id="username" name="username" placeholder="Enter username" required="true">
                                    </div>
                                    <div class="form-group">
                                        <label for="password"><i class="fas fa-key"></i> Password</label>
                                        <input class="au-input au-input--full" type="password" id="password" name="password" placeholder="Enter your password" required="true">
                                    </div>
                                    <div class="remember-me">
                                        <input type="checkbox" id="rememberMe" name="rememberMe">
                                        <label for="rememberMe">Remember Me</label>
                                    </div>
                                    <button class="au-btn au-btn--block au-btn--green m-b-20" type="submit" name="login">
                                        Log In to System
                                    </button>
                                    </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/vendor/jquery-3.2.1.min.js"></script>
    <script src="assets/vendor/bootstrap-4.1/popper.min.js"></script>
    <script src="assets/vendor/bootstrap-4.1/bootstrap.min.js"></script>
    <script src="assets/vendor/slick/slick.min.js"></script>
    <script src="assets/vendor/wow/wow.min.js"></script>
    <script src="assets/vendor/counter-up/jquery.waypoints.min.js"></script>
    <script src="assets/vendor/counter-up/jquery.counterup.min.js"></script>
    <script src="assets/vendor/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="assets/vendor/chartjs/Chart.bundle.min.js"></script>
    <script src="assets/vendor/select2/select2.min.js"></script>

    <script src="assets/js/main.js"></script>

</body>

</html>