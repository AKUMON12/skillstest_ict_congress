<!-- attendance.php -->
<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <title>Attendance - UC ICT Congress</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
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

        .attendance-form {
            margin: 20px 0;
        }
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
                while ($row = $result->fetch_assoc()) {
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