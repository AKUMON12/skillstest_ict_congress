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
                
                if ($conn->query($sql)) {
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