<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Used Car Dealership</title>
    <style>
        
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #dddddd; text-align: left; padding: 8px; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <h1>Exhibition Database - Cars List</h1>

    <?php
    
    require_once("settings.php");

   
    $conn = @mysqli_connect($host, $user, $pwd, $sql_db);

    
    if (!$conn) {
        echo "<p>Database connection failure: " . mysqli_connect_error() . "</p>";
    } else {
       
        $query = "SELECT car_id, make, model, price, yom FROM cars";
        
   
        $result = mysqli_query($conn, $query);


        if (!$result) {
            echo "<p>Something went wrong with the query execution.</p>";
        } else {
            if (mysqli_num_rows($result) > 0) {

                echo "<table>";
                echo "<tr>
                        <th>Car ID</th>
                        <th>Make</th>
                        <th>Model</th>
                        <th>Price ($)</th>
                        <th>Year of Manufacture</th>
                      </tr>";

                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['car_id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['make']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['model']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['price']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['yom']) . "</td>";
                    echo "</tr>";
                }
                
                echo "</table>";
            } else {
                echo "<p>There are no cars to display.</p>";
            }
            
            mysqli_free_result($result);
        }
        
        mysqli_close($conn);
    }
    ?>

</body>
</html>