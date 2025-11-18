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