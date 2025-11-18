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