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