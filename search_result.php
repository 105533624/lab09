<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #dddddd; text-align: left; padding: 8px; }
        th { background-color: #f2f2f2; }
        .back-link { display: inline-block; margin-top: 20px; text-decoration: none; color: #0066cc; }
    </style>
</head>
<body>

    <h1>Search Results</h1>

    <?php
    require_once("settings.php");

    $conn = @mysqli_connect($host, $user, $pwd, $sql_db);


    if (!$conn) {
        die("<p>Database connection failure: " . mysqli_connect_error() . "</p>");
    }

    if (isset($_GET['model']) && trim($_GET['model']) !== "") {
        $model = mysqli_real_escape_string($conn, trim($_GET['model']));
        
        $sql = "SELECT car_id, make, model, price, yom FROM cars WHERE model LIKE '%$model%'";
        

        $result = mysqli_query($conn, $sql);

        if (!$result) {
            echo "<p>Something went wrong with the search execution.</p>";
        } else {
            if (mysqli_num_rows($result) > 0) {
                echo "<table>";
                echo "<tr><th>ID</th><th>Make</th><th>Model</th><th>Price</th><th>Year</th></tr>";
                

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
                echo "<p>🚫 No matching cars found.</p>";
            }
            mysqli_free_result($result);
        }
    } else {
        echo "<p>⚠️ Please enter a model to search.</p>";
    }


    mysqli_close($conn);
    ?>

    <br>
    <a href="search_form.php" class="back-link">← Search Again</a>

</body>
</html>