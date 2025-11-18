<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <title>UC ICT Congress Registration System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .menu {
            background: #f4f4f4;
            padding: 20px;
            border-radius: 5px;
        }

        .menu select,
        .menu button {
            padding: 10px;
            margin: 5px;
        }

        .header {
            background: #003366;
            color: white;
            padding: 15px;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h2>University of Cebu (UC-Main)</h2>
            <h3>College of Computer Studies (CCS)</h3>
            <h4>ICT Congress Registration System</h4>
            <p>Login as: Local Admin | Full Name: Your family name</p>
        </div>

        <div class="menu">
            <h3>Choose your Transaction:</h3>
            <form method="post">
                <select name="menu_option" onchange="this.form.submit()">
                    <option value="">Select Transaction</option>
                    <option value="register">Register</option>
                    <option value="attendance">Attendance</option>
                    <option value="raffle">Raffle</option>
                    <option value="report_campus">Check My Campus</option>
                    <option value="report_summary">Generate Report</option>
                </select>
            </form>

            <?php
            if (!empty($_POST['menu_option'])) {
                $option = $_POST['menu_option'];
                switch ($option) {
                    case 'register':
                        header("Location: registration.php");
                        exit;
                    case 'attendance':
                        header("Location: attendance.php");
                        exit;
                    case 'raffle':
                        header("Location: raffle.php");
                        exit;
                    case 'report_campus':
                        header("Location: report_campus.php");
                        exit;
                    case 'report_summary':
                        header("Location: report_summary.php");
                        exit;
                }
            }
            ?>
        </div>
    </div>
</body>

</html>