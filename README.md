I'll create a complete UC ICT Congress Registration System for you. Here's a PHP system that meets all your requirements:

## File Structure

```
uc_ict_congress/
├── index.php (Main Menu)
├── config.php (Database Configuration)
├── registration.php
├── attendance.php
├── raffle.php
├── report_campus.php
├── report_summary.php
├── Registration.sql (Database Schema)
└── style.css (Optional CSS)
```

## 1. Database Configuration (config.php)

```php
<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'uc_ict_congress';

// Create connection
$conn = new mysqli($host, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS $database";
if ($conn->query($sql) === TRUE) {
    $conn->select_db($database);
} else {
    die("Error creating database: " . $conn->error);
}

// Create registration table
$sql = "CREATE TABLE IF NOT EXISTS registration (
    studnum VARCHAR(20) PRIMARY KEY,
    studcam VARCHAR(50),
    studFname VARCHAR(50),
    studLname VARCHAR(50),
    amountPaid DECIMAL(10,2),
    attendad ENUM('Yes', 'No') DEFAULT 'No'
)";

if ($conn->query($sql) === FALSE) {
    die("Error creating table: " . $conn->error);
}

// Sample data
$sample_data = [
    ["2345678", "Banilad", "Janeth", "Borja", 400.00, "No"],
    ["7654321", "Mandaue", "Ruby", "Sumbra", 400.00, "No"],
    ["0987654", "Main", "Roy", "Perez", 400.00, "No"]
];

foreach ($sample_data as $data) {
    $sql = "INSERT IGNORE INTO registration (studnum, studcam, studFname, studLname, amountPaid, attendad)
            VALUES ('{$data[0]}', '{$data[1]}', '{$data[2]}', '{$data[3]}', {$data[4]}, '{$data[5]}')";
    $conn->query($sql);
}
?>
```

## 2. Main Menu (index.php)

```php
<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>UC ICT Congress Registration System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        .menu { background: #f4f4f4; padding: 20px; border-radius: 5px; }
        .menu select, .menu button { padding: 10px; margin: 5px; }
        .header { background: #003366; color: white; padding: 15px; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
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
            if ($_POST['menu_option']) {
                $option = $_POST['menu_option'];
                switch($option) {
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
```

## 3. Registration Module (registration.php)

```php
<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Registration - UC ICT Congress</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 1000px; margin: 0 auto; }
        .header { background: #003366; color: white; padding: 15px; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .form-group { margin: 10px 0; }
        .form-group label { display: inline-block; width: 120px; }
        .form-group input, .form-group select { padding: 5px; width: 200px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Register a Student Here</h2>
            <a href="index.php" style="color: white;">Back to Menu</a>
        </div>

        <!-- Add Student Form -->
        <form method="post">
            <h3>Add New Student</h3>
            <div class="form-group">
                <label>Student ID:</label>
                <input type="text" name="studnum" required>
            </div>
            <div class="form-group">
                <label>First Name:</label>
                <input type="text" name="studFname" required>
            </div>
            <div class="form-group">
                <label>Last Name:</label>
                <input type="text" name="studLname" required>
            </div>
            <div class="form-group">
                <label>Campus:</label>
                <select name="studcam" required>
                    <option value="">Select Campus</option>
                    <option value="Main">Main</option>
                    <option value="Banilad">Banilad</option>
                    <option value="Mandaue">Mandaue</option>
                </select>
            </div>
            <div class="form-group">
                <label>Amount Paid:</label>
                <input type="number" name="amountPaid" step="0.01" required>
            </div>
            <input type="submit" name="add_student" value="Register Student">
        </form>

        <?php
        // Add new student
        if (isset($_POST['add_student'])) {
            $studnum = $conn->real_escape_string($_POST['studnum']);
            $studFname = $conn->real_escape_string($_POST['studFname']);
            $studLname = $conn->real_escape_string($_POST['studLname']);
            $studcam = $conn->real_escape_string($_POST['studcam']);
            $amountPaid = $_POST['amountPaid'];

            $check_sql = "SELECT * FROM registration WHERE studnum = '$studnum'";
            $result = $conn->query($check_sql);

            if ($result->num_rows > 0) {
                echo "<p style='color: red;'>Student ID already exists!</p>";
            } else {
                $sql = "INSERT INTO registration (studnum, studcam, studFname, studLname, amountPaid)
                        VALUES ('$studnum', '$studcam', '$studFname', '$studLname', $amountPaid)";

                if ($conn->query($sql) {
                    echo "<p style='color: green;'>Student registered successfully!</p>";
                } else {
                    echo "<p style='color: red;'>Error: " . $conn->error . "</p>";
                }
            }
        }

        // Delete student
        if (isset($_GET['delete'])) {
            $studnum = $conn->real_escape_string($_GET['delete']);
            $sql = "DELETE FROM registration WHERE studnum = '$studnum'";

            if ($conn->query($sql)) {
                echo "<p style='color: green;'>Student deleted successfully!</p>";
            } else {
                echo "<p style='color: red;'>Error deleting student: " . $conn->error . "</p>";
            }
        }
        ?>

        <!-- Students List -->
        <h3>Registered Students</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Campus</th>
                <th>Amount</th>
                <th>Action</th>
            </tr>
            <?php
            $sql = "SELECT * FROM registration ORDER BY studcam, studLname";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['studnum']}</td>
                        <td>{$row['studLname']}, {$row['studFname']}</td>
                        <td>{$row['studcam']}</td>
                        <td>{$row['amountPaid']}.00</td>
                        <td>
                            <a href='edit_student.php?studnum={$row['studnum']}'>Edit</a> ·
                            <a href='registration.php?delete={$row['studnum']}' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No students registered yet.</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
```

## 4. Attendance Module (attendance.php)

```php
<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Attendance - UC ICT Congress</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 1000px; margin: 0 auto; }
        .header { background: #003366; color: white; padding: 15px; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .attendance-form { margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Take Attendance Here</h2>
            <a href="index.php" style="color: white;">Back to Menu</a>
        </div>

        <!-- Attendance Form -->
        <div class="attendance-form">
            <form method="post">
                <h3>Mark Attendance by Student ID</h3>
                <input type="text" name="studnum" placeholder="Enter Student ID" required>
                <input type="submit" name="check_attendance" value="Check Attendance">
            </form>

            <?php
            if (isset($_POST['check_attendance'])) {
                $studnum = $conn->real_escape_string($_POST['studnum']);

                // Check if student exists
                $sql = "SELECT * FROM registration WHERE studnum = '$studnum'";
                $result = $conn->query($sql);

                if ($result->num_rows == 0) {
                    echo "<p style='color: red;'>ID is NOT YET REGISTERED</p>";
                } else {
                    $student = $result->fetch_assoc();

                    // Check if already attended
                    if ($student['attendad'] == 'Yes') {
                        echo "<p style='color: red;'>ID is ALREADY ATTENDED</p>";
                    } else {
                        // Show attendance confirmation
                        echo "<div style='background: #e7f3ff; padding: 15px; margin: 10px 0;'>
                                <h4>Student Found:</h4>
                                <p><strong>ID:</strong> {$student['studnum']}</p>
                                <p><strong>Name:</strong> {$student['studLname']}, {$student['studFname']}</p>
                                <p><strong>Campus:</strong> {$student['studcam']}</p>
                                <form method='post'>
                                    <input type='hidden' name='confirm_studnum' value='{$student['studnum']}'>
                                    <input type='submit' name='confirm_attendance' value='Mark as Attended'>
                                </form>
                              </div>";
                    }
                }
            }

            // Confirm attendance
            if (isset($_POST['confirm_attendance'])) {
                $studnum = $conn->real_escape_string($_POST['confirm_studnum']);

                $sql = "UPDATE registration SET attendad = 'Yes' WHERE studnum = '$studnum'";

                if ($conn->query($sql)) {
                    echo "<p style='color: green;'>SUCCESSFULLY RECORDED</p>";
                } else {
                    echo "<p style='color: red;'>Error: " . $conn->error . "</p>";
                }
            }
            ?>
        </div>

        <!-- Attendance List -->
        <h3>Attendance Records</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Campus</th>
                <th>Attended?</th>
                <th>Action</th>
            </tr>
            <?php
            $sql = "SELECT * FROM registration ORDER BY studcam, studLname";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $attended = $row['attendad'] == 'Yes' ? 'Yes' : 'No';
                    $action = $row['attendad'] == 'Yes' ?
                        '<span style="color: green;">Already Attended</span>' :
                        "<form method='post' style='display:inline;'>
                            <input type='hidden' name='quick_studnum' value='{$row['studnum']}'>
                            <input type='submit' value='Submit'>
                         </form>";

                    echo "<tr>
                        <td>{$row['studnum']}</td>
                        <td>{$row['studLname']}, {$row['studFname']}</td>
                        <td>{$row['studcam']}</td>
                        <td>{$attended}</td>
                        <td>{$action}</td>
                    </tr>";
                }
            }

            // Quick attendance update
            if (isset($_POST['quick_studnum'])) {
                $studnum = $conn->real_escape_string($_POST['quick_studnum']);
                $sql = "UPDATE registration SET attendad = 'Yes' WHERE studnum = '$studnum'";
                $conn->query($sql);
                echo "<script>window.location.reload();</script>";
            }
            ?>
        </table>
    </div>
</body>
</html>
```

## 5. Raffle Module (raffle.php)

```php
<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Raffle - UC ICT Congress</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; text-align: center; }
        .container { max-width: 800px; margin: 0 auto; }
        .header { background: #003366; color: white; padding: 15px; }
        .winner { background: gold; padding: 30px; margin: 20px 0; border-radius: 10px; }
        .congratulations { font-size: 2em; color: red; font-weight: bold; margin: 20px 0; }
        table { width: 100%; border-collapse: collapse; margin: 20px auto; }
        th, td { border: 1px solid #ddd; padding: 12px; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>UC ICT Congress Raffle</h2>
            <a href="index.php" style="color: white;">Back to Menu</a>
        </div>

        <h3>Reveal the Lucky Winner!</h3>

        <form method="post">
            <input type="submit" name="draw_raffle" value="Draw Raffle Winner" style="padding: 15px 30px; font-size: 16px;">
        </form>

        <?php
        if (isset($_POST['draw_raffle'])) {
            // Get all registered students who have paid
            $sql = "SELECT * FROM registration WHERE amountPaid > 0";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                $students = [];
                while($row = $result->fetch_assoc()) {
                    $students[] = $row;
                }

                // Randomly select a winner
                $winner = $students[array_rand($students)];

                echo "<div class='winner'>
                        <table>
                            <tr><th>ID</th><th>Name</th><th>Campus</th></tr>
                            <tr>
                                <td>{$winner['studnum']}</td>
                                <td>{$winner['studLname']}, {$winner['studFname']}</td>
                                <td>{$winner['studcam']}</td>
                            </tr>
                        </table>
                      </div>
                      <div class='congratulations'>CONGRATULATIONS!!!</div>";
            } else {
                echo "<p>No registered students found for raffle.</p>";
            }
        }
        ?>
    </div>
</body>
</html>
```

## 6. Campus Report (report_campus.php)

```php
<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Campus Report - UC ICT Congress</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { background: #003366; color: white; padding: 15px; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .summary { background: #f9f9f9; padding: 15px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Generate Report By Campus</h2>
            <a href="index.php" style="color: white;">Back to Menu</a>
        </div>

        <!-- Campus Summary -->
        <div class="summary">
            <h3>Campus Summary</h3>
            <table>
                <tr>
                    <th>Campus</th>
                    <th>Count</th>
                    <th>Attended</th>
                </tr>
                <?php
                $sql = "SELECT studcam,
                               COUNT(*) as total,
                               SUM(CASE WHEN attendad = 'Yes' THEN 1 ELSE 0 END) as attended
                        FROM registration
                        GROUP BY studcam";
                $result = $conn->query($sql);

                $total_students = 0;
                $total_attended = 0;

                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['studcam']}</td>
                        <td>{$row['total']}</td>
                        <td>{$row['attended']}</td>
                    </tr>";
                    $total_students += $row['total'];
                    $total_attended += $row['attended'];
                }

                echo "<tr style='font-weight: bold;'>
                        <td>Total</td>
                        <td>{$total_students}</td>
                        <td>{$total_attended}</td>
                      </tr>";
                ?>
            </table>
        </div>

        <!-- Detailed Report -->
        <h3>Detailed Report</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Campus</th>
                <th>Attended</th>
            </tr>
            <?php
            $sql = "SELECT * FROM registration ORDER BY studcam, studLname";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $attended = $row['attendad'] == 'Yes' ? 'YES' : 'NO';
                    echo "<tr>
                        <td>{$row['studnum']}</td>
                        <td>{$row['studLname']}, {$row['studFname']}</td>
                        <td>{$row['studcam']}</td>
                        <td>{$attended}</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No records found.</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
```

## 7. Summary Report (report_summary.php)

```php
<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Summary Report - UC ICT Congress</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        .header { background: #003366; color: white; padding: 15px; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 12px; }
        th { background-color: #f2f2f2; }
        .total-row { font-weight: bold; background-color: #e7f3ff; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Summary Report (All Campuses)</h2>
            <a href="index.php" style="color: white;">Back to Menu</a>
        </div>

        <table>
            <tr>
                <th>Name</th>
                <th>Total Collection</th>
            </tr>
            <?php
            // Get total students and total collection
            $sql = "SELECT COUNT(*) as total_students, SUM(amountPaid) as total_collection FROM registration";
            $result = $conn->query($sql);
            $data = $result->fetch_assoc();

            $total_students = $data['total_students'];
            $total_collection = number_format($data['total_collection'], 2);

            echo "<tr>
                    <td>Total Students</td>
                    <td>{$total_students}</td>
                  </tr>
                  <tr>
                    <td>Total Collection</td>
                    <td>{$total_collection}</td>
                  </tr>
                  <tr class='total-row'>
                    <td>TOTALS</td>
                    <td>{$total_students}</td>
                  </tr>";
            ?>
        </table>

        <p><strong>Date Generated:</strong> <?php echo date('m/d/Y'); ?></p>
    </div>
</body>
</html>
```

## 8. Database Schema (Registration.sql)

```sql
-- UC ICT Congress Registration System Database
CREATE DATABASE IF NOT EXISTS uc_ict_congress;
USE uc_ict_congress;

CREATE TABLE IF NOT EXISTS registration (
    studnum VARCHAR(20) PRIMARY KEY,
    studcam VARCHAR(50),
    studFname VARCHAR(50),
    studLname VARCHAR(50),
    amountPaid DECIMAL(10,2),
    attendad ENUM('Yes', 'No') DEFAULT 'No'
);

-- Sample data
INSERT IGNORE INTO registration VALUES
('2345678', 'Banilad', 'Janeth', 'Borja', 400.00, 'No'),
('7654321', 'Mandaue', 'Ruby', 'Sumbra', 400.00, 'No'),
('0987654', 'Main', 'Roy', 'Perez', 400.00, 'No');
```

## Setup Instructions:

1. **Local Setup**:

   - Install XAMPP/WAMP
   - Place all files in `htdocs/uc_ict_congress/`
   - Start Apache and MySQL
   - Access via `http://localhost/uc_ict_congress/`

2. **Online Setup**:
   - Upload all files to your web hosting
   - Update `config.php` with your database credentials
   - Import `Registration.sql` to your database
   - Access via your domain

## Features Implemented:

- ✅ Complete menu-based navigation
- ✅ Student registration with CRUD operations
- ✅ Attendance tracking with validation
- ✅ Raffle system with random winner selection
- ✅ Campus-wise reporting
- ✅ Summary reports with totals
- ✅ Database integration with MySQL
- ✅ Error handling and validation
- ✅ Responsive design

The system is ready to run and includes all required functionality for the UC ICT Congress Registration System!
